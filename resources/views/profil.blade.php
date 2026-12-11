@extends('component.layout')
@section('content')
    <div class="pt-32 pb-16 bg-nature-50 min-h-screen">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="mb-8 text-center animate__animated animate__fadeInDown">
                <h2 class="font-serif text-3xl md:text-4xl text-nature-900 font-bold mb-2">Profil Pendaki</h2>
                <p class="text-gray-600">Informasi data diri Anda yang terdaftar pada sistem.</p>
                <div class="h-1 w-16 bg-earth mx-auto mt-4 rounded-full"></div>
            </div>

            <div
                class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative smooth-shadow animate__animated animate__fadeInUp">
                <!-- Header Card -->
                <div
                    class="bg-nature-900 px-8 py-6 border-b-4 border-earth flex flex-col sm:flex-row items-center sm:items-start gap-5 text-center sm:text-left">
                    <div
                        class="w-20 h-20 bg-earth rounded-full flex items-center justify-center text-nature-900 text-4xl shadow-lg border-4 border-white">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="mt-2 sm:mt-0">
                        <h4 class="text-2xl text-white font-bold tracking-wide">{{ Auth::user()->name }}</h4>
                        <span
                            class="inline-flex items-center bg-nature-800 text-nature-200 text-xs px-3 py-1 rounded-full border border-nature-700 mt-2 font-mono shadow-sm">
                            <i class="fa-solid fa-id-badge mr-1.5"></i> ID: P{{ Auth::user()->id }}
                        </span>
                        <span
                            class="inline-flex items-center bg-earth text-nature-900 text-xs px-3 py-1 rounded-full font-bold ml-2 mt-2 shadow-sm">
                            <i class="fa-solid fa-star mr-1.5"></i> {{ Auth::user()->role ?? 'Pendaki' }}
                        </span>
                    </div>
                    <!-- Tombol Edit Profil -->
                    <div class="mt-4 sm:ml-auto sm:mt-0">
                        <button onclick="document.getElementById('editProfilModal').classList.remove('hidden')"
                            class="px-5 py-2.5 bg-earth text-nature-900 rounded-lg font-bold shadow hover:bg-yellow-400 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Profil
                        </button>
                    </div>
                </div>

                <!-- Body Card -->
                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

                        <!-- Kolom Kiri -->
                        <div>
                            <h5
                                class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-5 flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                                    <i class="fa-solid fa-address-card text-sm"></i>
                                </div>
                                Data Akun & Pribadi
                            </h5>

                            <div class="space-y-5 text-sm">
                               
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <span
                                        class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold">Email</span>
                                    <span class="font-medium text-gray-800">{{ Auth::user()->email }}</span>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                        <span
                                            class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold">Jenis
                                            Kelamin</span>
                                        <span class="font-medium text-gray-800">{{ Auth::user()->jenis_kelamin }}</span>
                                    </div>
                                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                        <span
                                            class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold">Tempat, Tanggal Lahir</span>
                                        <span
                                            class="font-medium text-gray-800">{{ Auth::user()->tempat_lahir }}, {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('d M Y') }}</span>
                                    </div>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <span
                                        class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold">Identitas
                                        Pribadi ({{ Auth::user()->jenis_identitas }})</span>
                                    <span
                                        class="font-mono font-bold text-gray-800 block mt-1">{{ Auth::user()->nomor_ktp }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div>
                            <h5
                                class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-5 flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                                    <i class="fa-solid fa-address-book text-sm"></i>
                                </div>
                                Kontak & Fisik
                            </h5>

                            <div class="space-y-5 text-sm">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                        <span
                                            class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold"><i
                                                class="fa-solid fa-phone mr-1"></i> No. Telepon</span>
                                        <span class="font-medium text-gray-800">{{ Auth::user()->no_HP }}</span>
                                    </div>
                                    <div class="bg-red-50 p-3 rounded-xl border border-red-100">
                                        <span
                                            class="block text-red-500 text-xs mb-1 uppercase tracking-wider font-semibold"><i
                                                class="fa-solid fa-kit-medical mr-1"></i> Telp. Darurat</span>
                                        <span class="font-bold text-red-700">{{ Auth::user()->no_telp_darurat }}</span>
                                    </div>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <span class="block text-gray-500 text-xs mb-1 uppercase tracking-wider font-semibold"><i
                                            class="fa-solid fa-map-location-dot mr-1"></i> Alamat Lengkap</span>
                                    <span class="font-medium text-gray-800">{{ Auth::user()->alamat }}</span>
                                </div>

                                <div class="p-4 bg-nature-50 rounded-xl border border-nature-100">
                                    <span
                                        class="block text-nature-700 text-xs mb-3 uppercase tracking-wider font-bold">Kondisi
                                        Fisik</span>
                                    <div class="flex flex-wrap gap-4">
                                        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-lg shadow-sm flex-1">
                                            <div
                                                class="w-10 h-10 rounded-full bg-nature-100 flex items-center justify-center text-nature-600">
                                                <i class="fa-solid fa-weight-scale"></i>
                                            </div>
                                            <div>
                                                <span class="block text-gray-500 text-xs">Berat Badan</span>
                                                <span
                                                    class="font-bold text-gray-900 text-base">{{ Auth::user()->berat_badan }}
                                                    <span class="text-xs text-gray-400 font-normal">kg</span></span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-lg shadow-sm flex-1">
                                            <div
                                                class="w-10 h-10 rounded-full bg-nature-100 flex items-center justify-center text-nature-600">
                                                <i class="fa-solid fa-ruler-vertical"></i>
                                            </div>
                                            <div>
                                                <span class="block text-gray-500 text-xs">Tinggi Badan</span>
                                                <span
                                                    class="font-bold text-gray-900 text-base">{{ Auth::user()->tinggi_badan }}
                                                    <span class="text-xs text-gray-400 font-normal">cm</span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(Auth::user()->lampiran_ktp)
                        <!-- Lampiran Identitas -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <h5 class="font-bold text-lg text-nature-800 mb-4 flex items-center">
                                <i class="fa-solid fa-paperclip text-nature-500 mr-2"></i> Surat Keterangan / Lampiran Identitas
                            </h5>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 inline-block">
                                <img src="{{ asset('storage/' . Auth::user()->lampiran_ktp) }}" 
     alt="Lampiran KTP"
     class="max-w-full rounded-lg shadow-sm border border-gray-300 transition-transform duration-300 hover:scale-105 cursor-pointer"
     style="max-height: 400px; object-fit: contain; width: auto;">
                                <p class="text-xs text-gray-500 mt-2">{{ Auth::user()->jenis_identitas }}: {{ Auth::user()->nomor_ktp }}</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profil Modal -->
    <div id="editProfilModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-80 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-3xl max-h-[90vh] overflow-hidden shadow-2xl flex flex-col">
            <!-- Header -->
            <div class="bg-nature-900 px-6 py-4 flex justify-between items-center text-white border-b-4 border-earth">
                <h3 class="font-bold text-lg flex items-center gap-2"><i class="fa-solid fa-user-pen"></i> Edit Data Profil</h3>
                <button type="button" onclick="document.getElementById('editProfilModal').classList.add('hidden')" class="text-nature-200 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 overflow-y-auto bg-nature-50 flex-grow custom-scrollbar">
                <form action="{{ route('profil.update') }}" method="POST" id="formEditProfil">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Grup Data Pribadi -->
                        <div class="space-y-4">
                            <h5 class="font-bold text-nature-800 border-b border-gray-200 pb-2 mb-3">Data Pribadi</h5>
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ Auth::user()->tempat_lahir }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ Auth::user()->tanggal_lahir }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                                    <option value="Laki-laki" {{ Auth::user()->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ Auth::user()->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Berat Badan (kg) <span class="text-red-500">*</span></label>
                                    <input type="number" name="berat_badan" value="{{ Auth::user()->berat_badan }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Tinggi Badan (cm) <span class="text-red-500">*</span></label>
                                    <input type="number" name="tinggi_badan" value="{{ Auth::user()->tinggi_badan }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                                </div>
                            </div>
                        </div>

                        <!-- Grup Kontak -->
                        <div class="space-y-4">
                            <h5 class="font-bold text-nature-800 border-b border-gray-200 pb-2 mb-3">Kontak & Alamat</h5>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">No. Telepon / WA <span class="text-red-500">*</span></label>
                                <input type="text" name="no_HP" value="{{ Auth::user()->no_HP }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">No. Telp Darurat <span class="text-red-500">*</span></label>
                                <input type="text" name="no_telp_darurat" value="{{ Auth::user()->no_telp_darurat }}" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-900 focus:ring-2 focus:ring-nature-500 shadow-sm" required>{{ Auth::user()->alamat }}</textarea>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('editProfilModal').classList.add('hidden')" class="px-6 py-2.5 bg-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-400 shadow-sm">
                    Batal
                </button>
                <button type="submit" form="formEditProfil" class="px-6 py-2.5 bg-earth text-nature-900 font-bold rounded-lg hover:bg-yellow-500 shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
@endsection