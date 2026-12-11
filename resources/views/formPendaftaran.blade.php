@extends('component.layout')

@section('content')
    <div class="pt-32 pb-16 bg-nature-50 min-h-screen">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="mb-8 text-center animate__animated animate__fadeInDown">
                <h2 class="font-serif text-3xl md:text-4xl text-nature-900 font-bold mb-2">Form Pendaftaran</h2>
                <p class="text-gray-600">Silakan lengkapi data pendakian Anda di bawah ini.</p>
                <div class="h-1 w-16 bg-earth mx-auto mt-4 rounded-full"></div>
            </div>

            <form action="{{ route('bookings.store') }}" method="POST" class="animate__animated animate__fadeInUp">
                @csrf
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-10 mb-8 smooth-shadow">

                    <!-- Section 1: Detail Pendakian -->
                    <h5 class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-6 flex items-center">
                        <div
                            class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                            <i class="fa-solid fa-calendar-days text-sm"></i>
                        </div>
                        Detail Pendakian
                    </h5>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pendakian <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                min="{{ date('Y-m-d') }}" required>

                            <!-- Area Notifikasi Kuota -->
                            <div id="quotaInfo" class="mt-2 text-sm font-medium hidden">
                                <span class="bg-gray-100 text-gray-700 py-1 px-3 rounded-full inline-flex items-center">
                                    <i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengecek Kuota...
                                </span>
                            </div>
                            <!-- Flash Error dari Server jika lolos frontend tapi gagal di backend -->
                            @error('tanggal')
                                <p class="text-red-500 text-sm mt-2 italic flex items-center"><i
                                        class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lama Pendakian (Hari) <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="waktu_pendakian"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                min="1" value="2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Rombongan <span
                                    class="text-red-500">*</span></label>
                            <input type="number" id="jumlah_orang" name="jumlah_orang"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                min="1" value="1" required>
                        </div>
                    </div>

                    <!-- Section 2: Ketua Rombongan -->
                    <h5 class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-6 mt-8 flex items-center">
                        <div
                            class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                            <i class="fa-solid fa-user-tie text-sm"></i>
                        </div>
                        Informasi Ketua Rombongan
                    </h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ketua <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_ketua"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-500 focus:outline-none shadow-sm"
                                value="{{ Auth::user()->name }}" readonly>
                        </div>
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIK Ketua <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nik_ketua"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                value="{{ Auth::user()->nomor_ktp }}" placeholder="16 Digit NIK Lengkap" required>
                        </div>
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email <span
                                    class="text-red-500">*</span></label>
                            <input type="email" name="email_ketua"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-500 focus:outline-none shadow-sm"
                                value="{{ Auth::user()->email }}" readonly>
                        </div>
                        <div class="lg:col-span-1 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="telp_ketua"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                value="{{ Auth::user()->no_HP }}" placeholder="08xxx..." required>
                        </div>
                        <div class="lg:col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon Darurat <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="telp_darurat"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-nature-500 focus:border-nature-500 outline-none transition-all shadow-sm"
                                placeholder="08xxx..." required>
                        </div>
                    </div>

                    <!-- Section 3: Data Anggota -->
                    <h5 class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-6 mt-8 flex items-center">
                        <div
                            class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                        Data Anggota
                    </h5>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6 flex items-start gap-3">
                        <i class="fa-solid fa-circle-info text-blue-500 mt-1"></i>
                        <p class="text-sm text-blue-800 leading-relaxed">
                            Silakan isi data diri seluruh anggota pendakian. Untuk anggota yang belum memiliki akun tidak perlu mendaftar, langsung isikan data dirinya di bawah ini. Pastikan data yang dimasukkan valid dan sesuai kartu identitas.
                        </p>
                    </div>

                    <div id="member_rows" class="space-y-4 mb-8">
                        <!-- Cards di-generate via JS -->
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-10 flex justify-end">
                        <button type="submit" id="btnSubmit"
                            class="bg-earth text-nature-900 font-bold py-3.5 px-8 rounded-full hover:bg-yellow-400 transition-all shadow-lg transform hover:-translate-y-1 w-full md:w-auto text-base flex items-center justify-center gap-2">
                            Simpan & Lanjut Pembayaran <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const inputJumlah = document.getElementById('jumlah_orang');
        const container = document.getElementById('member_rows');
        const inputTanggal = document.getElementById('tanggal');
        const quotaInfo = document.getElementById('quotaInfo');
        const btnSubmit = document.getElementById('btnSubmit');

        let sisaKuotaAktif = 0;

        // Validasi Sisa Kuota
        function validateQuota() {
            const reqJumlah = parseInt(inputJumlah.value) || 0;
            if (inputTanggal.value && sisaKuotaAktif !== null) {
                if (reqJumlah > sisaKuotaAktif) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                    alert(`Maaf, sisa kuota untuk tanggal ini hanya ${sisaKuotaAktif} orang. Silahkan hubungi admin`);
                } else {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        inputTanggal.addEventListener('change', function () {
            const tanggal = this.value;
            if (!tanggal) {
                quotaInfo.classList.add('hidden');
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                return;
            }

            quotaInfo.classList.remove('hidden');
            quotaInfo.innerHTML = `<span class="bg-gray-100 text-gray-700 py-1 px-3 rounded-full inline-flex items-center text-xs"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengecek Kuota...</span>`;

            fetch(`/check-quota?tanggal=${tanggal}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        sisaKuotaAktif = data.sisa_kuota;
                        if (sisaKuotaAktif > 0) {
                            quotaInfo.innerHTML = `<span class="bg-green-100 text-green-700 border border-green-200 py-1 px-3 rounded-full inline-flex items-center text-xs"><i class="fa-solid fa-check-circle mr-1"></i> Tersedia ${sisaKuotaAktif} Kuota</span>`;
                        } else {
                            quotaInfo.innerHTML = `<span class="bg-red-100 text-red-700 border border-red-200 py-1 px-3 rounded-full inline-flex items-center text-xs"><i class="fa-solid fa-ban mr-1"></i> Kuota Penuh</span>`;
                        }
                        validateQuota();
                    } else {
                        quotaInfo.innerHTML = `<span class="text-red-500 text-xs italic"><i class="fa-solid fa-circle-exclamation mr-1"></i> Gagal memuat kuota</span>`;
                        sisaKuotaAktif = null;
                        btnSubmit.disabled = false;
                        btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                })
                .catch(error => {
                    quotaInfo.innerHTML = `<span class="text-red-500 text-xs italic"><i class="fa-solid fa-wifi mr-1"></i> Gangguan Jaringan</span>`;
                    console.error("Error fetching quota:", error);
                    sisaKuotaAktif = null;
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                });
        });

        function updateRows() {
            const jumlah = inputJumlah.value;
            container.innerHTML = '';
            
            // Ambil data dari server-side (Blade)
            
            const userKTP = '{{ Auth::user()->nomor_ktp ?? '' }}';
            const userAlamat = '{{ Auth::user()->alamat ?? '' }}';
            const userNama = '{{ Auth::user()->name }}';
            const userTelp = '{{ Auth::user()->no_HP ?? '' }}';
            const userTempatLahir = '{{ Auth::user()->tempat_lahir ?? '' }}';
            // Parse and format leader's birth date if available
            const userTanggalLahirRaw = '{{ Auth::user()->tanggal_lahir ?? ''}}';
            
            
            let userTTL = '';
            if(userTempatLahir && userTanggalLahirRaw) {
               const dateObj = new Date(userTanggalLahirRaw);
               // Simple text format
               const day = dateObj.getDate().toString().padStart(2, '0');
               const monthNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Ags", "Sep", "Okt", "Nov", "Des"];
               const month = monthNames[dateObj.getMonth()];
               const year = dateObj.getFullYear();
               userTTL = `${userTempatLahir}, ${day} ${month} ${year}`;
            }

            for (let i = 0; i < jumlah; i++) {
                const isFirst = (i === 0);
                const roleLabel = isFirst ? 'Ketua Rombongan' : `Anggota ${i}`;
                const badgeColor = isFirst ? 'bg-earth text-nature-900' : 'bg-gray-200 text-gray-700';

                let nikHtml = '';
                if(isFirst) {
                    nikHtml = `
                    <div class="col-span-1 md:col-span-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1">NIK KTP <span class="text-red-500">*</span></label>
                        <input type="text" name="members[${i}][nik]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm shadow-sm bg-gray-50 text-gray-600 cursor-not-allowed" value="${userKTP}" required readonly>
                    </div>
                    `;
                } else {
                    nikHtml = `
                    <div class="col-span-1 md:col-span-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1">NIK KTP/KK <span class="text-red-500">*</span></label>
                        <input type="text" name="members[${i}][nik]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm shadow-sm" placeholder="16 Digit NIK" required pattern="[0-9]{16}" title="Masukkan 16 digit angka NIK">
                        <span class="text-[10px] text-gray-400 mt-1 block italic">*Bagi anak di bawah 17 tahun, gunakan NIK dari Kartu Keluarga (KK).</span>
                    </div>
                    `;
                }

                container.innerHTML += `
                    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="text-xs font-bold px-3 py-1 rounded-full ${badgeColor}">${roleLabel}</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div class="col-span-1 md:col-span-1">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="members[${i}][nama]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm transition-shadow shadow-sm ${isFirst ? 'bg-gray-50 text-gray-600 cursor-not-allowed' : ''}" value="${isFirst ? userNama : ''}" required placeholder="Nama Lengkap" ${isFirst ? 'readonly' : ''}>
                            </div>

                            ${nikHtml}

                            <div class="col-span-1 md:col-span-1">
                                <label class="block text-xs font-medium text-gray-500 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                                <input type="text" name="members[${i}][telp]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm transition-shadow shadow-sm" value="${isFirst ? userTelp : ''}" required placeholder="08xxx...">
                            </div>

                            <div class="col-span-1 md:col-span-1">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Tempat & Tgl Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="members[${i}][tempat_tanggal_lahir]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm transition-shadow shadow-sm ${isFirst ? 'bg-gray-50 text-gray-600' : ''}" value="${isFirst ? userTTL : ''}" required placeholder="Contoh: Madiun, 10 Sep 2000" ${isFirst && userTTL ? 'readonly' : ''}>
                            </div>

                            <div class="col-span-1 md:col-span-1">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="members[${i}][jenis_kelamin]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm transition-shadow shadow-sm" required>
                                    <option value="" ${!isFirst ? 'selected' : ''}>Pilih...</option>
                                    <option value="Laki-Laki" ${isFirst && '{{ Auth::user()->jenis_kelamin }}' === 'Laki-Laki' ? 'selected' : ''}>Laki-Laki</option>
                                    <option value="Perempuan" ${isFirst && '{{ Auth::user()->jenis_kelamin }}' === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-span-1 md:col-span-1 lg:col-span-3">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Alamat Domisili <span class="text-red-500">*</span></label>
                                <input type="text" name="members[${i}][alamat]" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-nature-500 outline-none text-sm transition-shadow shadow-sm ${isFirst && userAlamat ? 'bg-gray-50 text-gray-600 cursor-not-allowed' : ''}" value="${isFirst ? userAlamat : ''}" required placeholder="Alamat Singkat" ${isFirst && userAlamat ? 'readonly' : ''}>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        inputJumlah.addEventListener('change', function () {
            updateRows();
            validateQuota();
        });
        updateRows();
    </script>
@endsection