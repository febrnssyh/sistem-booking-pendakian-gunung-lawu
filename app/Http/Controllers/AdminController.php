<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

use App\Models\Setting;

class AdminController extends Controller
{
    public function beranda()
    {
        // Mengambil data admin dari guard 'admin'
        $user = Auth::guard('admin')->user();

        // Menghitung jumlah pendaki dari tabel users
        $jumlahMember = User::count();

        $today = \Carbon\Carbon::today()->format('Y-m-d');

        // Menghitung total pendaki hari ini (berdasarkan tanggal pendakian hari ini yang sudah terbayar/aktif)
        $totalPendakiHariIni = Booking::whereDate('tanggal', $today)
            ->whereIn('status', ['Sudah Dibayar', 'Sedang Mendaki', 'Selesai'])
            ->sum('jumlah_orang');

        // MENGAMBIL SETTING KUOTA
        $quotaSetting = Setting::where('key', 'daily_quota')->first();
        $dailyQuota = $quotaSetting ? (int) $quotaSetting->value : 200; // default 200

        // TAMBAHAN: Menghitung jumlah orang yang saat ini sedang di gunung (Status: Sedang Mendaki)
        $pendakiAktif = Booking::where('status', 'Sedang Mendaki')->sum('jumlah_orang');

        // TAMBAHAN: Mengambil 5 data pendaftaran paling baru untuk tabel ringkasan
        $pendaftarTerbaru = Booking::with('user')->latest()->take(5)->get();

        $jalurStats = [];
        $remainingQuota = max(0, $dailyQuota - $totalPendakiHariIni);

        return view('admin.dashboard', compact('user', 'jumlahMember', 'totalPendakiHariIni', 'jalurStats', 'pendakiAktif', 'pendaftarTerbaru', 'dailyQuota', 'remainingQuota'));
    }

    public function daftarMember()
    {
        // Mengambil semua user (pendaki) karena sudah tidak ada Admin di tabel ini
        $members = User::latest()->get();

        return view('admin.daftarMember', compact('members'));
    }

    public function editMember($id)
    {
        $member = User::findOrFail($id);
        return view('admin.editMember', compact('member'));
    }



    public function updateMember(Request $request, $id)
    {
        $member = User::findOrFail($id);

        $request->validate([
            'jenis_identitas' => 'required|string',
            'nomor_ktp' => 'required|string|unique:users,nomor_ktp,' . $id,
            'lampiran_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Opsional
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_HP' => 'required|string',
            'no_telp_darurat' => 'required|string',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'alamat' => 'required|string',
        ]);

        // Jika admin mengupload foto KTP baru
        if ($request->hasFile('lampiran_ktp')) {
            if ($member->lampiran_ktp) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($member->lampiran_ktp);
            }
            $lampiranPath = $request->file('lampiran_ktp')->store('lampiran_identitas', 'public');
            $member->lampiran_ktp = $lampiranPath;
        }

        // Simpan sisa data lainnya
        $member->update([
            'jenis_identitas' => $request->jenis_identitas,
            'nomor_ktp' => $request->nomor_ktp,
            'name' => $request->name,
            'email' => $request->email,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_HP' => $request->no_HP,
            'no_telp_darurat' => $request->no_telp_darurat,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.daftarMember')->with('success', 'Data Pendaki berhasil diperbarui!');
    }

    // Logika Check-In
    public function checkIn($id) {
        $booking = Booking::findOrFail($id);

        // Pastikan Check-In hanya bisa dilakukan ketika sudah memasuki atau melewati tanggal naik pendaftaran
        $tglNaik = \Carbon\Carbon::parse($booking->tanggal)->startOfDay();
        if (now()->startOfDay()->lt($tglNaik)) {
            return redirect()->back()->with('error', 'Belum bisa Check-In sebelum tanggal pendakian (' . $tglNaik->format('d M Y') . ')');
        }

        $booking->update([
            'status' => 'Sedang Mendaki',
            'check_in_time' => now()
        ]);
        return redirect()->back()->with('success', 'Rombongan berhasil Check-In.');
    }

    // Logika Check-Out
    public function checkOut($id)
    {
        $booking = Booking::findOrFail($id);

        // Pastikan hanya yang sedang mendaki yang bisa check-out
        if ($booking->status !== 'Sedang Mendaki') {
            return redirect()->back()->with('error', 'Pendaki belum melakukan Check-In sebelumnya.');
        }

        $booking->update([
            'status' => 'Selesai',
            'check_out_time' => \Carbon\Carbon::now(), // Catat waktu Check-Out
        ]);

        return redirect()->back()->with('success', 'Check-Out berhasil! Pendakian selesai.');
    }

    // Update Kuota Harian atau Spesifik Tanggal
    public function updateQuota(Request $request)
    {
        $request->validate([
            'daily_quota' => 'required|integer|min:0',
            'tanggal' => 'nullable|date',
        ]);

        if ($request->filled('tanggal')) {
            \App\Models\Quota::updateOrCreate(
                ['tanggal' => $request->tanggal],
                ['kuota' => $request->daily_quota]
            );
            return redirect()->route('admin.dashboard')->with('success', 'Batas kuota untuk tanggal ' . $request->tanggal . ' berhasil diperbarui!');
        } else {
            Setting::updateOrCreate(
                ['key' => 'daily_quota'],
                ['value' => $request->daily_quota]
            );

            return redirect()->route('admin.dashboard')->with('success', 'Batas kuota harian default berhasil diperbarui!');
        }
    }

    // Fitur Scanner QR Code dengan Dekripsi AES
    public function scanTicket(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
        ]);

        try {
            // Dekripsi data QR Code menggunakan sistem Crypt bawaan Laravel (AES-256)
            $decryptedOrderId = \Illuminate\Support\Facades\Crypt::decryptString($request->qr_data);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Jika gagal didekripsi, berarti tiket palsu atau QR bukan dari sistem ini
            return redirect()->back()->with('error', 'Tiket Palsu atau Tidak Valid!');
        }

        // Cari data pendaftaran berdasarkan order_id yang berhasil didekripsi
        $booking = Booking::where('order_id', $decryptedOrderId)->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Data Pendaftaran Tidak Ditemukan!');
        }

        // Cek status, pastikan hanya yang "Sudah Dibayar" yang bisa check-in
        if ($booking->status === 'Sudah Dibayar') {
            $tglNaik = \Carbon\Carbon::parse($booking->tanggal)->startOfDay();
            if (now()->startOfDay()->lt($tglNaik)) {
                return redirect()->back()->with('error', 'Belum bisa Check-In! Tanggal naik untuk tiket ini adalah ' . $tglNaik->format('d M Y'));
            }

            $booking->update([
                'status' => 'Sedang Mendaki',
                'check_in_time' => now()
            ]);

            return redirect()->back()->with('success', 'Berhasil Check-In! Selamat mendaki Rombongan ' . $booking->user->name);
        } elseif ($booking->status === 'Sedang Mendaki') {
            return redirect()->back()->with('error', 'Tim ini sudah melakukan Check-In sebelumnya!');
        } else {
            return redirect()->back()->with('error', 'Tiket ini belum dibayar atau statusnya tidak valid (Status saat ini: ' . $booking->status . ')');
        }
    }
}