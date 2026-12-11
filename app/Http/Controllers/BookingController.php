<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User; // Tambahkan ini untuk mencari ID User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Transaction;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // 1. Logika Update Otomatis Status Hangus (Tetap Ada)
        $expiredBookings = Booking::where('tanggal', '<', \Carbon\Carbon::today())
            ->where('status', 'Sudah Dibayar')
            ->get();
        foreach ($expiredBookings as $expired) {
            $expired->update(['status' => 'Hangus']);
        }

        // Logika expired 3 jam untuk status Pending
        $expiredPending = Booking::where('status', 'Pending')
            ->where('created_at', '<=', \Carbon\Carbon::now()->subHours(3))
            ->get();
        foreach ($expiredPending as $pending) {
            $pending->update(['status' => 'Hangus']);
        }

        // 2. Logika FITUR NO 3: Dashboard Widgets (Statistik Ringkas)
        $stats = [
            'pendaki_belum_turun' => Booking::where('status', 'Sedang Mendaki')
                                        ->get()
                                        ->filter(function($booking) {
                                            $tglTurun = \Carbon\Carbon::parse($booking->tanggal)->addDays($booking->waktu_pendakian - 1)->endOfDay();
                                            return now() > $tglTurun;
                                        })->sum('jumlah_orang'),
            'pending_payment' => Booking::where('status', 'Pending')->count(),
            'sedang_mendaki' => Booking::where('status', 'Sedang Mendaki')->count(),
        ];

        // 3. Logika FITUR NO 1: Filter Status & Tanggal
        $query = Booking::with('user');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $bookings = $query->latest()->paginate(9)->withQueryString();

        return view('admin.daftarPendaftar', compact('bookings', 'stats'));
    }

    public function adminShow($id)
    {
        $booking = Booking::with('user')->findOrFail($id);
        return view('admin.detailPendaftar', compact('booking'));
    }

    // 4. Logika FITUR NO 4: Bulk Actions (Aksi Massal)
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        if ($ids) {
            Booking::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', 'Data terpilih berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Tidak ada data yang dipilih.');
    }

    public function create()
    {
        // Cek apakah user sudah punya booking yang aktif
        $activeBooking = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Sudah Dibayar', 'Sedang Mendaki'])
            ->first();

        if ($activeBooking) {
            return redirect()->route('riwayatPendaftaran')->with('error', 'Anda tidak dapat membuat pendaftaran baru. Selesaikan atau tunggu admin memproses Check-Out pada pendakian Anda yang masih aktif.');
        }

        $quotaSetting = \App\Models\Setting::where('key', 'daily_quota')->first();
        $dailyQuota = $quotaSetting ? (int) $quotaSetting->value : 200;

        return view('formPendaftaran', compact('dailyQuota'));
    }

    // Fungsi tambahan untuk cek sisa kuota via AJAX di front-end
    public function checkQuota(Request $request)
    {
        $tanggal = $request->query('tanggal');

        if (!$tanggal) {
            return response()->json(['success' => false, 'message' => 'Tanggal wajib diisi.']);
        }

        $quotaSpesifik = \App\Models\Quota::where('tanggal', $tanggal)->first();
        if ($quotaSpesifik) {
            $dailyQuota = $quotaSpesifik->kuota;
        } else {
            $quotaSetting = \App\Models\Setting::where('key', 'daily_quota')->first();
            $dailyQuota = $quotaSetting ? (int) $quotaSetting->value : 200;
        }

        $totalPendaki = \App\Models\Booking::whereDate('tanggal', $tanggal)
            ->whereNotIn('status', ['Dibatalkan'])
            ->sum('jumlah_orang');

        $sisaKuota = max(0, $dailyQuota - $totalPendaki);

        return response()->json([
            'success' => true,
            'sisa_kuota' => $sisaKuota,
            'tanggal' => $tanggal
        ]);
    }

    public function store(Request $request)
    {
        // Validasi ganda: Cek kembali apakah user sudah punya booking yang aktif saat submit
        $activeBooking = Booking::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Sudah Dibayar', 'Sedang Mendaki'])
            ->first();

        if ($activeBooking) {
            return redirect()->route('riwayatPendaftaran')->with('error', 'Pendaftaran ditolak. Anda masih memiliki pendakian yang aktif.');
        }

        $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu_pendakian' => 'required|integer|min:1',
            'jumlah_orang' => 'required|integer|min:1',
            'nama_ketua' => 'required|string', // Tambahkan ini
            'nik_ketua' => 'required',
            'telp_ketua' => 'required',
            'telp_darurat' => 'required',      // Tambahkan ini
            'members' => 'required|array',
        ]);

        // Definisikan harga per orang (Contoh: 20rb)
        $harga_per_orang = 20000;
        $total_harga = $request->jumlah_orang * $harga_per_orang;

        // Validasi Kuota Harian
        $tanggal_booking = $request->tanggal;
        $jumlah_booking = $request->jumlah_orang;

        $quotaSpesifik = \App\Models\Quota::where('tanggal', $tanggal_booking)->first();
        if ($quotaSpesifik) {
            $dailyQuota = $quotaSpesifik->kuota;
        } else {
            $quotaSetting = \App\Models\Setting::where('key', 'daily_quota')->first();
            $dailyQuota = $quotaSetting ? (int) $quotaSetting->value : 200; // default 200
        }

        // Cek total orang yang sudah booking (status belum dibatalkan) di tanggal tsb
        $totalPendakiHariItu = \App\Models\Booking::whereDate('tanggal', $tanggal_booking)
            ->whereNotIn('status', ['Dibatalkan'])
            ->sum('jumlah_orang');

        $sisaKuota = $dailyQuota - $totalPendakiHariItu;

        if ($jumlah_booking > $sisaKuota) {
            return redirect()->back()->withErrors([
                'tanggal' => 'Maaf, sisa kuota untuk tanggal ' . \Carbon\Carbon::parse($tanggal_booking)->format('d F Y') . ' hanya tersisa ' . max(0, $sisaKuota) . ' orang.'
            ])->withInput();
        }

        $semuaNama = collect($request->members)->pluck('nama')->implode(', ');
        $semuaNik = collect($request->members)->pluck('nik')->implode(', ');
        $semuaTelp = collect($request->members)->pluck('telp')->implode(', ');
        $semuaTTL = collect($request->members)->pluck('tempat_tanggal_lahir')->implode(', ');
        $semuaJK = collect($request->members)->pluck('jenis_kelamin')->implode(', ');
        $semuaAlamat = collect($request->members)->pluck('alamat')->implode(', ');

        // Create shadow accounts for members
        foreach ($request->members as $member) {
            $user = User::where('nomor_ktp', $member['nik'])->first();
            if (!$user) {
                $ttl_parts = explode(', ', $member['tempat_tanggal_lahir']);
                $tempat_lahir = $ttl_parts[0] ?? '-';
                $tanggal_lahir = null;
                if (isset($ttl_parts[1])) {
                    try {
                        $tanggal_lahir = \Carbon\Carbon::parse($ttl_parts[1])->format('Y-m-d');
                    } catch (\Exception $e) {
                        $tanggal_lahir = null;
                    }
                }
                
                User::create([
                    'name' => $member['nama'],
                    'nomor_ktp' => $member['nik'],
                    'no_HP' => $member['telp'],
                    'jenis_kelamin' => $member['jenis_kelamin'],
                    'alamat' => $member['alamat'],
                    'tempat_lahir' => $tempat_lahir,
                    'tanggal_lahir' => $tanggal_lahir,
                    'email' => 'shadow_' . $member['nik'] . '@example.com',
                    'password' => bcrypt('password123'),
                    'role' => 'Pendaki',
                    'is_active' => false,
                ]);
            }
        }

        \App\Models\Booking::create([
            'order_id' => 'ORDER-' . Auth::id() . '-' . time(),
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'waktu_pendakian' => $request->waktu_pendakian,
            'jumlah_orang' => $request->jumlah_orang,
            'nama_ketua' => $request->nama_ketua,
            'nik_ketua' => $request->nik_ketua,
            'telp_ketua' => $request->telp_ketua,
            'telp_darurat' => $request->telp_darurat,
            'email_ketua' => Auth::user()->email,
            'nama_pendaki' => $semuaNama,
            'nik_pendaki' => $semuaNik,
            'telp_pendaki' => $semuaTelp,
            'tempat_tanggal_lahir_pendaki' => $semuaTTL,
            'jenis_kelamin_pendaki' => $semuaJK,
            'alamat' => $semuaAlamat,
            'total_harga' => $total_harga,
            'status' => 'Pending',
        ]);

        return redirect()->route('riwayatPendaftaran')->with('success', 'Booking berhasil!');
    }

    // Fungsi tambahan untuk AJAX mencari user berdasarkan ID
    // Cari fungsi findUser di BookingController.php dan ubah menjadi:

    public function findUser($id)
    {
        // Ubah huruf 'CK' menjadi 'P' agar sistem menghapus huruf P sebelum mencari ID angka
        $id_bersih = (int) str_ireplace('P', '', $id);

        // Cari user menggunakan ID yang sudah bersih (angka murni)
        $user = User::where('id', $id_bersih)
            ->where('role', '!=', 'Admin')
            ->first();

        if ($user) {
            return response()->json([
                'success' => true,
                'nama' => $user->name,
                'alamat' => $user->alamat ?? '',
                'nik' => $user->nomor_ktp ?? ''
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'ID User tidak ditemukan atau merupakan akun Admin.'
        ]);
    }

    /**
     * Menghapus data pendaftaran (untuk Admin)
     */
    public function destroy($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);
        $booking->delete();

        return redirect()->back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    // app/Http/Controllers/BookingController.php

    public function riwayatPendaftaran()
    {
        // Update otomatis status 'Hangus' jika tanggal pendakian sudah lewat dan belum check-in
        $expiredBookings = Booking::where('user_id', Auth::id())
            ->where('tanggal', '<', \Carbon\Carbon::today())
            ->where('status', 'Sudah Dibayar')
            ->get();
            
        foreach ($expiredBookings as $expired) {
            $expired->update(['status' => 'Hangus']);
        }

        $expiredPending = Booking::where('user_id', Auth::id())
            ->where('status', 'Pending')
            ->where('created_at', '<=', \Carbon\Carbon::now()->subHours(3))
            ->get();
            
        foreach ($expiredPending as $pending) {
            $pending->update(['status' => 'Hangus']);
        }

        $bookings = Booking::where('user_id', Auth::id())->latest()->get();

        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = false;

        foreach ($bookings as $booking) {
            // Cek jika statusnya bukan settlement (untuk memastikan data terbaru dari Midtrans)
            if ($booking->payment_status !== 'settlement') {
                try {
                    $statusResponse = \Midtrans\Transaction::status($booking->order_id);
                    $status = json_decode(json_encode($statusResponse), true);
                    $trxStatus = $status['transaction_status'] ?? '';

                    // Simpan status mentah dari Midtrans ke payment_status
                    $updateData = ['payment_status' => $trxStatus];

                    // Sinkronkan dengan kolom status (untuk tampilan teks utama)
                    if ($trxStatus == 'settlement' || $trxStatus == 'capture') {
                        // Jangan ubah jadi Sudah Dibayar jika sudah terlanjur direvisi jadi Hangus
                        if ($booking->status !== 'Hangus') {
                            $updateData['status'] = 'Sudah Dibayar';
                        }
                    } elseif (in_array($trxStatus, ['expire', 'cancel', 'deny'])) {
                        $updateData['status'] = 'Dibatalkan';
                    }

                    // Menggunakan model update alih-alih stdClass update
                    Booking::where('id', $booking->id)->update($updateData);
                    
                    // Update data model lokal untuk tampilan agar sinkron langsung
                    if (isset($updateData['status'])) {
                         $booking->status = $updateData['status'];
                    }

                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        return view('riwayatPendaftaran', compact('bookings'));
    }
    // Menampilkan detail pendaftaran
    public function show($id)
    {
        // Cari booking berdasarkan ID dan pastikan milik user yang login
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('booking_show', compact('booking'));
    }

    // Logika Pembayaran (Sederhana menggunakan Snap Midtrans)
    public function bayar($id)
    {
        $booking = Booking::findOrFail($id);

        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $booking->order_id,
                'gross_amount' => $booking->total_harga,
            ],
            'customer_details' => [
                'first_name' => $booking->nama_ketua,
                'email' => $booking->email_ketua,
                'phone' => $booking->telp_ketua,
            ],
            // TAMBAHKAN INI: Memaksa kembali ke localhost
            'callbacks' => [
                'finish' => route('riwayatPendaftaran'),
                'unfinish' => route('riwayatPendaftaran'),
                'error' => route('riwayatPendaftaran'),
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $booking->update(['snap_token' => $snapToken]);

        return view('payment', compact('snapToken', 'booking'));
    }


    public function batalPembayaran($id)
    {
        // Cari booking berdasarkan ID dan pastikan milik user yang login
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Logika: Hanya bisa dibatalkan jika statusnya belum dibayar (Pending)
        if ($booking->status == 'Pending' || $booking->status == 'Menunggu Pembayaran') {
            $booking->update([
                'status' => 'Dibatalkan',
                'payment_status' => 'cancel'
            ]);
            return redirect()->route('riwayatPendaftaran')->with('success', 'Pendaftaran berhasil dibatalkan.');
        }

        return redirect()->back()->with('error', 'Pendaftaran yang sudah dibayar tidak dapat dibatalkan.');
    }
}