<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Admin;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    // MENAMPILKAN HALAMAN LOGIN
    public function loginForm()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. Coba login sebagai ADMIN (menggunakan guard 'admin' dan provider 'admins')
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard'); // Sesuaikan dengan nama route di web.php
        }

        // 2. Jika gagal, coba login sebagai USER/PENDAKI (menggunakan guard 'web')
        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();
            // Gunakan route name 'home' bukan path '/home'
            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // --- TAMBAHKAN FUNGSI DI BAWAH INI ---

    // MENAMPILKAN HALAMAN REGISTER (Ini yang tadi hilang)
    public function registerForm()
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    // PROSES REGISTER
    public function register(Request $request)
    {
        // Cek apakah NIK terdaftar sebagai shadow account (belum aktif)
        $shadowAccount = User::where('nomor_ktp', $request->nomor_ktp)
            ->where('is_active', false)
            ->first();

        // 1. Validasi semua inputan dari form
        $rules = [
            'jenis_identitas' => 'required|string',
            'lampiran_ktp_base64' => 'required|string', // Validasi base64 string
            'nomor_ktp' => 'required|string',
            'name' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before_or_equal:' . \Carbon\Carbon::now()->subYears(17)->format('Y-m-d'),
            'no_HP' => 'required|string',
            'no_telp_darurat' => 'required|string',
            'email' => 'required|string|email|max:255|unique:users',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'alamat' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ];

        if (!$shadowAccount) {
            $rules['nomor_ktp'] .= '|unique:users,nomor_ktp';
        }

        $validator = Validator::make($request->all(), $rules, [
            'tanggal_lahir.before_or_equal' => 'Umur pendaftar minimal 17 tahun untuk membuat akun.',
            'nomor_ktp.unique' => 'Nomor Identitas (KTP) sudah terdaftar dan aktif dalam sistem.',
        ]);

        // Jika ada validasi yang gagal, kembalikan user ke form beserta errornya
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 2. Proses decode base64 KTP dan simpan sebagai file gambar
        $lampiranPath = null;
        if ($request->filled('lampiran_ktp_base64')) {
            $base64_image = $request->input('lampiran_ktp_base64');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64_image, $type)) {
                $image_data = substr($base64_image, strpos($base64_image, ',') + 1);
                $image_type = strtolower($type[1]); // jpg, png, dll

                $image_data = base64_decode(str_replace(' ', '+', $image_data));

                if ($image_data !== false) {
                    $filename = 'ktp_' . time() . '_' . uniqid() . '.' . $image_type;
                    $filePath = 'lampiran_identitas/' . $filename;

                    \Illuminate\Support\Facades\Storage::disk('public')->put($filePath, $image_data);
                    $lampiranPath = $filePath;
                }
            }
        }

        // 3. Masukkan atau update data ke database
        if ($shadowAccount) {
            $shadowAccount->update([
                'jenis_identitas' => $request->jenis_identitas,
                'lampiran_ktp' => $lampiranPath,
                'name' => $request->name,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_HP' => $request->no_HP,
                'no_telp_darurat' => $request->no_telp_darurat,
                'email' => $request->email,
                'jenis_kelamin' => $request->jenis_kelamin,
                'berat_badan' => $request->berat_badan,
                'tinggi_badan' => $request->tinggi_badan,
                'alamat' => $request->alamat,
                'password' => Hash::make($request->password),
                'is_active' => true,
            ]);
        } else {
            $user = User::create([
                'jenis_identitas' => $request->jenis_identitas,
                'lampiran_ktp' => $lampiranPath,
                'nomor_ktp' => $request->nomor_ktp,
                'name' => $request->name,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_HP' => $request->no_HP,
                'no_telp_darurat' => $request->no_telp_darurat,
                'email' => $request->email,
                'jenis_kelamin' => $request->jenis_kelamin,
                'berat_badan' => $request->berat_badan,
                'tinggi_badan' => $request->tinggi_badan,
                'alamat' => $request->alamat,
                'password' => Hash::make($request->password),
                'is_active' => true,
            ]);
        }

        // 4. Arahkan kembali ke halaman login (TIDAK otomatis login)
        return redirect('/login')->with('success', 'Akun pendaki berhasil dibuat. Silakan login menggunakan Email/Username Anda!');
    }

    // --- SELESAI PENAMBAHAN ---

    // CEK KETERSEDIAAN NIK / KTP (AJAX)
    public function checkNik(Request $request)
    {
        $nik = $request->query('nik');
        if (!$nik) {
            return response()->json(['exists' => false]);
        }
        
        $exists = User::where('nomor_ktp', $nik)->where('is_active', true)->exists();
        return response()->json(['exists' => $exists]);
    }

    // HALAMAN LUPA PASSWORD
    public function forgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    // PROSES LUPA PASSWORD - Generate token dan kirim
    public function processForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak ditemukan di sistem kami.',
        ]);

        $user = User::where('email', $request->email)->first();
        
        // Generate random token
        $token = bin2hex(random_bytes(32));
        $expiresAt = now()->addHour(); // Token berlaku 1 jam
        
        // Simpan token ke database
        $user->update([
            'reset_token' => $token,
            'reset_token_expires_at' => $expiresAt,
        ]);

        // Buat link reset password
        $resetLink = route('password.show-reset', ['token' => $token]);

        // Kirim email dengan link reset
        Mail::to($user->email)->send(new ResetPasswordMail($user, $resetLink));
        
        return redirect()->route('password.request')->with('success', 'Email reset password telah dikirim ke ' . $user->email . '. Silakan cek email Anda (termasuk folder Spam).');
    }

    // HALAMAN RESET PASSWORD
    public function showResetPasswordForm($token)
    {
        $user = User::where('reset_token', $token)->first();

        if (!$user || $user->reset_token_expires_at < now()) {
            return redirect()->route('password.request')->withErrors([
                'token' => 'Link reset password tidak valid atau sudah kadaluarsa.',
            ]);
        }

        return view('auth.reset_password', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    // PROSES RESET PASSWORD
    public function processResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)
            ->where('reset_token', $request->token)
            ->first();

        if (!$user || $user->reset_token_expires_at < now()) {
            return back()->withErrors([
                'token' => 'Token tidak valid atau sudah kadaluarsa.',
            ]);
        }

        // Update password dan hapus token
        $user->update([
            'password' => Hash::make($request->password),
            'reset_token' => null,
            'reset_token_expires_at' => null,
        ]);

        return redirect()->route('login')->with('success', 'Kata sandi Anda berhasil diperbarui. Silakan login dengan password baru Anda.');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}