@extends('component.layout')

@section('content')
    <div
        class="min-h-screen bg-nature-50 pt-32 pb-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden flex items-start justify-center">
        <!-- Dekorasi Latar Belakang -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 rounded-full bg-earth opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-nature-700 opacity-5 blur-3xl"></div>

        <div class="max-w-4xl w-full">
            <div class="text-center mb-10 animate__animated animate__fadeInDown">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-nature-900 tracking-tight">
                    Pendaftaran Akun Baru
                </h2>
                <p class="mt-3 text-sm md:text-base text-gray-600 max-w-2xl mx-auto">
                    Lengkapi formulir di bawah ini dengan data yang valid dan sesuai dengan kartu identitas Anda untuk
                    memulai petualangan di Gunung Lawu.
                </p>
            </div>

            <div
                class="bg-white rounded-3xl shadow-xl overflow-hidden relative z-10 border border-gray-100 smooth-shadow animate__animated animate__fadeInUp border-t-4 border-t-earth">
                <div class="p-8 md:p-10">

                    {{-- Tampilkan error jika ada --}}
                    @if ($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-8 shadow-sm">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fa-solid fa-triangle-exclamation text-red-500 mt-0.5"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-bold text-red-800">Terdapat kesalahan pada isian form:</h3>
                                    <ul class="mt-2 list-disc pl-5 text-sm text-red-700 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Container alert untuk validasi realtime dengan JS --}}
                    <div id="js-error-container" class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-8 shadow-sm hidden">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fa-solid fa-triangle-exclamation text-red-500 mt-0.5"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-bold text-red-800">Terdapat kesalahan pada isian form:</h3>
                                <ul id="js-error-list" class="mt-2 list-disc pl-5 text-sm text-red-700 space-y-1">
                                    {{-- List error dimunculkan lewat JS --}}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-10">
                        @csrf

                        <!-- Section: Data Identitas -->
                        <div>
                            <div class="flex items-center gap-3 border-b border-gray-200 pb-3 mb-6">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-700 flex items-center justify-center">
                                    <i class="fa-solid fa-id-card text-sm"></i>
                                </div>
                                <h3 class="text-lg font-bold text-nature-900">Data Identitas</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Identitas <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="jenis_identitas"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm font-medium"
                                        value="KTP" readonly required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto KTP <span
                                            class="text-red-500">*</span></label>

                                    <!-- Input hidden untuk menampung base64 gambar yang dicrop -->
                                    <input type="hidden" name="lampiran_ktp_base64" id="lampiran_ktp_base64" required>

                                    <!-- Tombol trigger modal kamera / upload -->
                                    <button type="button" id="btn-ktp-modal"
                                        class="w-full relative flex items-center justify-center gap-2 rounded-xl border border-nature-600 bg-nature-50 px-4 py-3 text-nature-700 font-bold hover:bg-nature-600 hover:text-white transition-all shadow-sm group">
                                        <i class="fa-solid fa-camera group-hover:scale-110 transition-transform"></i>
                                        <span id="ktp-btn-text">Ambil Foto KTP</span>
                                    </button>

                                    <!-- Preview Image Kecil -->
                                    <div id="ktp-preview-container" class="mt-3 hidden items-center gap-3">
                                        <img id="ktp-preview-img" src=""
                                            class="h-16 w-24 object-cover rounded-lg border-2 border-nature-500 shadow-sm">
                                        <span class="text-sm font-semibold text-green-600 flex items-center gap-1"><i
                                                class="fa-solid fa-circle-check"></i> Foto Tersimpan</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Identitas <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="nomor_ktp"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="16 Digit Nomor KTP" required>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Data Pribadi -->
                        <div>
                            <div class="flex items-center gap-3 border-b border-gray-200 pb-3 mb-6">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-700 flex items-center justify-center">
                                    <i class="fa-solid fa-user text-sm"></i>
                                </div>
                                <h3 class="text-lg font-bold text-nature-900">Data Pribadi</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                                <div class="md:col-span-8">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="name"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Sesuai Kartu Identitas" required>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Lahir <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="tempat_lahir"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Contoh: Madiun" required>
                                </div>

                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Lahir <span
                                            class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_lahir"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        required>
                                    <p class="text-[11px] text-gray-500 mt-2 flex items-start gap-1.5 leading-snug">
                                        <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                                        <span class="italic">Syarat usia minimal pendaftaran akun utama adalah 17 tahun.</span>
                                    </p>
                                </div>

                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">No. Telepon/WA <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="no_HP"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="0812..." required>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Telp. Darurat <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="no_telp_darurat"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Keluarga/Kerabat" required>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Aktif <span
                                            class="text-red-500">*</span></label>
                                    <input type="email" name="email"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="nama@email.com" required>
                                </div>

                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kelamin <span
                                            class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        required>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Berat Badan (kg) <span
                                            class="text-red-500">*</span></label>
                                    <input type="number" name="berat_badan"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Contoh: 65" required>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Tinggi Badan (cm) <span
                                            class="text-red-500">*</span></label>
                                    <input type="number" name="tinggi_badan"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Contoh: 170" required>
                                </div>

                                <div class="md:col-span-12">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap <span
                                            class="text-red-500">*</span></label>
                                    <textarea name="alamat" rows="3"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        placeholder="Nama jalan, RT/RW, Kecamatan, Kota/Kabupaten, Provinsi"
                                        required></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Keamanan Akun -->
                        <div>
                            <div class="flex items-center gap-3 border-b border-gray-200 pb-3 mb-6">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-700 flex items-center justify-center">
                                    <i class="fa-solid fa-shield-halved text-sm"></i>
                                </div>
                                <h3 class="text-lg font-bold text-nature-900">Keamanan Akun</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi <span
                                            class="text-red-500">*</span></label>
                                    <input type="password" name="password"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Sandi <span
                                            class="text-red-500">*</span></label>
                                    <input type="password" name="password_confirmation"
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-nature-500 focus:border-nature-500 transition-colors shadow-sm"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 flex items-start gap-4 shadow-sm">
                            <i class="fa-solid fa-circle-info text-yellow-600 text-xl mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-yellow-800 mb-1">Penting Diketahui</h4>
                                <p class="text-sm text-yellow-700 leading-relaxed">
                                    Pendaftaran akun membutuhkan verifikasi oleh Admin pada jam kerja (08:00 - 16:00 WIB).
                                    Pastikan semua data identitas yang dilampirkan dapat terbaca dengan jelas untuk
                                    mempercepat proses verifikasi.
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="/"
                                class="w-full sm:w-auto px-8 py-3.5 bg-gray-100 text-gray-700 rounded-full font-bold hover:bg-gray-200 transition-colors shadow-sm text-center">
                                Batal
                            </a>
                            <button type="submit"
                                class="w-full sm:w-auto px-10 py-3.5 bg-earth text-nature-900 rounded-full font-bold hover:bg-yellow-400 transition-all shadow-md transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </form>

                    <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                        <p class="text-sm text-gray-600">
                            Sudah punya akun? <a href="/login"
                                class="font-bold text-nature-700 hover:text-earth transition-colors underline decoration-2 underline-offset-4">Masuk
                                di sini</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal KTP Camera / Cropper -->
    <div id="ktpModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-80 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[95vh] overflow-hidden shadow-2xl flex flex-col">
            <!-- Header -->
            <div class="bg-nature-800 px-6 py-4 flex justify-between items-center text-white shrink-0">
                <h3 class="font-bold text-lg flex items-center gap-2"><i class="fa-solid fa-camera"></i> Ambil/Unggah Foto
                    KTP</h3>
                <button type="button" id="closeKtpModal" class="text-nature-200 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 flex-grow overflow-y-auto flex flex-col justify-center items-center bg-gray-50">

                <!-- Opsi Sumber -->
                <div class="flex gap-4 mb-4 z-10 w-full justify-center">
                    <button type="button" id="btn-use-camera"
                        class="px-5 py-2.5 bg-nature-600 text-white font-bold rounded-lg shadow hover:bg-nature-700 flex items-center gap-2">
                        <i class="fa-solid fa-video"></i> Buka Kamera
                    </button>
                    <!-- Input file (Upload) -->
                    <label
                        class="px-5 py-2.5 bg-earth text-nature-900 font-bold rounded-lg shadow hover:bg-yellow-500 cursor-pointer flex items-center gap-2">
                        <i class="fa-solid fa-folder-open"></i> Pilih File
                        <input type="file" id="upload-ktp-file" accept="image/jpeg, image/png, image/jpg" class="hidden">
                    </label>
                </div>

                <!-- Video View (Awal Kamera) -->
                <div id="camera-container" class="hidden w-full flex-col items-center">
                    <div
                        class="relative w-full aspect-video bg-black rounded-xl overflow-hidden shadow-inner flex justify-center items-center">
                        <video id="ktp-video" autoplay playsinline class="h-full w-full object-cover"></video>
                        <!-- KTP Overlay Guide -->
                        <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                            <div
                                class="border-4 border-dashed border-earth/70 rounded-xl w-3/4 h-3/4 shadow-[0_0_0_9999px_rgba(0,0,0,0.5)]">
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btn-capture"
                        class="mt-4 px-8 py-3 bg-earth text-nature-900 font-bold rounded-full shadow-lg hover:scale-105 transition-transform flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-camera"></i> Ambil Foto
                    </button>
                </div>

                <!-- Cropper View (Setelah Capture/Upload) -->
                <div id="cropper-container"
                    class="hidden w-full flex-col items-center bg-white p-2 border border-gray-200 rounded-xl shadow-inner">
                    <div class="w-full h-[40vh] md:h-[400px]">
                        <img id="ktp-image-target" src="" class="block max-w-full">
                    </div>
                    <p class="text-sm text-gray-500 mt-3 font-medium flex items-center gap-1"><i
                            class="fa-solid fa-crop"></i> Sesuaikan rasio gambar dengan KTP Anda</p>
                </div>

            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3 hidden shrink-0"
                id="modal-footer-actions">
                <button type="button" id="btn-retake"
                    class="px-5 py-2.5 bg-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-400">
                    Ulangi
                </button>
                <button type="button" id="btn-crop-save"
                    class="px-5 py-2.5 bg-nature-700 text-white font-bold rounded-lg hover:bg-nature-800 flex items-center gap-2 shadow-md">
                    <i class="fa-solid fa-check"></i> Simpan Hasil
                </button>
            </div>
        </div>
    </div>

    <!-- Cropper.js CSS & JS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Unset unused validation variables
            const usernameInput = document.querySelector('input[name="username"]');
            if (usernameInput) usernameInput.remove();

            // Cropper Logic
            const modal = document.getElementById('ktpModal');
            const btnOpenModal = document.getElementById('btn-ktp-modal');
            const btnCloseModal = document.getElementById('closeKtpModal');

            const btnUseCamera = document.getElementById('btn-use-camera');
            const uploadFile = document.getElementById('upload-ktp-file');

            const cameraContainer = document.getElementById('camera-container');
            const video = document.getElementById('ktp-video');
            const btnCapture = document.getElementById('btn-capture');

            const cropperContainer = document.getElementById('cropper-container');
            const imageTarget = document.getElementById('ktp-image-target');

            const modalFooter = document.getElementById('modal-footer-actions');
            const btnRetake = document.getElementById('btn-retake');
            const btnCropSave = document.getElementById('btn-crop-save');

            const inputBase64 = document.getElementById('lampiran_ktp_base64');
            const previewContainer = document.getElementById('ktp-preview-container');
            const previewImg = document.getElementById('ktp-preview-img');
            const ktpBtnText = document.getElementById('ktp-btn-text');

            let stream = null;
            let cropper = null;

            // Open Modal
            btnOpenModal.addEventListener('click', () => {
                modal.classList.remove('hidden');
                resetModal();
            });

            // Close Modal
            btnCloseModal.addEventListener('click', () => {
                closeKtpModal();
            });

            function closeKtpModal() {
                modal.classList.add('hidden');
                stopCamera();
                if (cropper) cropper.destroy();
            }

            function resetModal() {
                stopCamera();
                if (cropper) cropper.destroy();
                cameraContainer.classList.add('hidden');
                cropperContainer.classList.add('hidden');
                modalFooter.classList.add('hidden');
                imageTarget.src = '';
                uploadFile.value = '';
            }

            // Start Camera
            btnUseCamera.addEventListener('click', async () => {
                resetModal();
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: "environment" } // Prefer back camera on mobile
                    });
                    video.srcObject = stream;
                    cameraContainer.classList.remove('hidden');
                } catch (err) {
                    alert("Akses kamera ditolak atau kamera tidak ditemukan.");
                    console.error(err);
                }
            });

            // Stop Camera
            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
            }

            // Capture Photo
            btnCapture.addEventListener('click', () => {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);

                const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
                stopCamera();
                cameraContainer.classList.add('hidden');

                initCropper(dataUrl);
            });

            // Upload File
            uploadFile.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        resetModal();
                        initCropper(event.target.result);
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });

            // Initialize Cropper.js
            function initCropper(imageSrc) {
                cropperContainer.classList.remove('hidden');
                modalFooter.classList.remove('hidden');

                imageTarget.src = imageSrc;

                cropper = new Cropper(imageTarget, {
                    aspectRatio: 85.6 / 53.98, // Rasio KTP (ID Card standar)
                    viewMode: 1,
                    autoCropArea: 0.9,
                    dragMode: 'move',
                    background: false,
                });
            }

            // Retake
            btnRetake.addEventListener('click', () => {
                resetModal();
            });

            // Crop & Save
            btnCropSave.addEventListener('click', () => {
                if (!cropper) return;

                // Get cropped canvas
                const canvas = cropper.getCroppedCanvas({
                    width: 800, // standard width
                    imageSmoothingQuality: 'high',
                });

                // Convert to base64
                const base64Data = canvas.toDataURL('image/jpeg', 0.85);

                // Put into hidden input
                inputBase64.value = base64Data;

                // Change UI status
                previewImg.src = base64Data;
                previewContainer.classList.remove('hidden');
                btnOpenModal.classList.remove('bg-nature-50', 'text-nature-700');
                btnOpenModal.classList.add('bg-green-50', 'text-green-700', 'border-green-500');
                ktpBtnText.innerText = "Ubah Foto KTP";

                closeKtpModal();
            });

            // --- REALTIME VALIDATION LOGIC (KTP & UMUR) ---
            const nikInput = document.querySelector('input[name="nomor_ktp"]');
            const dobInput = document.querySelector('input[name="tanggal_lahir"]');
            const submitBtn = document.querySelector('button[type="submit"]');
            const jsErrorContainer = document.getElementById('js-error-container');
            const jsErrorList = document.getElementById('js-error-list');

            let isNikValid = true;
            let isDobValid = true;
            let nikTimeout;

            function updateSubmitStatus() {
                jsErrorList.innerHTML = '';
                let hasError = false;

                if (!isNikValid) {
                    hasError = true;
                    const li = document.createElement('li');
                    li.textContent = 'Nomor Identitas (KTP) sudah terdaftar di dalam sistem.';
                    jsErrorList.appendChild(li);
                }

                if (!isDobValid) {
                    hasError = true;
                    const li = document.createElement('li');
                    li.textContent = 'Umur pendaftar minimal 17 tahun untuk membuat akun.';
                    jsErrorList.appendChild(li);
                }

                if (hasError) {
                    jsErrorContainer.classList.remove('hidden');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed', 'hover:-translate-y-0');
                    submitBtn.classList.remove('hover:-translate-y-1');
                } else {
                    jsErrorContainer.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed', 'hover:-translate-y-0');
                    submitBtn.classList.add('hover:-translate-y-1');
                }
            }

            // Validasi Umur Realtime (diubah/diklik)
            dobInput.addEventListener('change', function() {
                const dob = new Date(this.value);
                if(isNaN(dob.getTime())) {
                    isDobValid = true; 
                    updateSubmitStatus();
                    return;
                }
                const today = new Date();
                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                isDobValid = age >= 17;
                updateSubmitStatus();
            });

            // Validasi KTP Realtime (diketik) - menggunakan debouncing
            nikInput.addEventListener('input', function() {
                clearTimeout(nikTimeout);
                const nik = this.value.trim();
                
                if (nik.length < 16) {
                    isNikValid = true; // jangan divalidasi kalau belum lengkap 16 digit agar user tidak panik 
                    updateSubmitStatus();
                    return;
                }

                nikTimeout = setTimeout(async () => {
                    try {
                        const response = await fetch(`/check-nik?nik=${nik}`);
                        const data = await response.json();
                        isNikValid = !data.exists;
                        updateSubmitStatus();
                    } catch (err) {
                        console.error('Error checking NIK:', err);
                    }
                }, 600); // delay 600ms
            });

        });
    </script>
@endsection