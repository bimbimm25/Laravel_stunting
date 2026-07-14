<x-app-layout>
    <!-- Header -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight ml-2">
                    {{ __('Prediksi Stunting Baru') }}
                </h2>
            </div>
            <div class="space-x-2">
                <a href="{{ route('landing') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-600 bg-white border border-gray-200 py-1.5 px-3 rounded-md shadow-sm transition"> Beranda</a>
                <a href="{{ route('stunting.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-blue-600 bg-white border border-gray-200 py-1.5 px-3 rounded-md shadow-sm transition"> Riwayat</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Error -->
            @if ($errors->has('api'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    {{ $errors->first('api') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('api'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm flex items-center shadow-sm">
                    Terdapat kesalahan pada isian form Anda. Silakan periksa kembali kolom yang berwarna merah.
                </div>
            @endif

            <form action="{{ route('stunting.store') }}" method="POST">
                @csrf
                
                
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                    <div class="xl:col-span-5 space-y-6">
                        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
                                <h3 class="font-bold text-gray-800 text-md"> Identitas & Fisik Balita</h3>
                            </div>
                            
                            <div class="p-6 space-y-5">
                                <!-- Nama -->
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nama Balita</label>
                                    <input type="text" name="nama_balita" value="{{ old('nama_balita') }}" placeholder="Opsional"
                                        class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('nama_balita') border-red-500 @else border-gray-200 @enderror">
                                    @error('nama_balita')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>

                                <!-- Usia & JK -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Usia (Bulan) <span class="text-red-500">*</span></label>
                                        <input type="number" name="usia_bulan" value="{{ old('usia_bulan') }}" min="0" max="60"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('usia_bulan') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('usia_bulan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">J. Kelamin <span class="text-red-500">*</span></label>
                                        <select name="jenis_kelamin" class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('jenis_kelamin') border-red-500 @else border-gray-200 @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <!-- Berat & Panjang Lahir -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Berat Lahir (kg) <span class="text-red-500">*</span></label>
                                        <input type="number" step="0.01" name="berat_lahir_kg" value="{{ old('berat_lahir_kg') }}" placeholder="cth: 3.2"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('berat_lahir_kg') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('berat_lahir_kg')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Panjang Lahir (cm) <span class="text-red-500">*</span></label>
                                        <input type="number" step="0.1" name="panjang_lahir_cm" value="{{ old('panjang_lahir_cm') }}" placeholder="cth: 50.0"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('panjang_lahir_cm') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('panjang_lahir_cm')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <!-- Tinggi Ibu -->
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tinggi Badan Ibu (cm) <span class="text-red-500">*</span></label>
                                    <input type="number" step="0.1" name="tinggi_ibu_cm" value="{{ old('tinggi_ibu_cm') }}" placeholder="cth: 160.0"
                                        class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('tinggi_ibu_cm') border-red-500 @else border-gray-200 @enderror" required>
                                    @error('tinggi_ibu_cm')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KOLOM Gizi & Lingkungan  -->
                    
                    <div class="xl:col-span-7 space-y-6">
                        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 h-full flex flex-col">
                            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
                                <h3 class="font-bold text-gray-800 text-md"> Gizi, Kesehatan & Lingkungan</h3>
                            </div>
                            
                            <div class="p-6 space-y-5 flex-grow">
                                <!-- ASI, Protein, Frekuensi -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">ASI Eksklusif <span class="text-red-500">*</span></label>
                                        <select name="asi_eksklusif" class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('asi_eksklusif') border-red-500 @else border-gray-200 @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Ya" {{ old('asi_eksklusif') == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('asi_eksklusif') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                        @error('asi_eksklusif')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Protein Harian (g) <span class="text-red-500">*</span></label>
                                        <input type="number" step="0.1" name="protein_harian" value="{{ old('protein_harian') }}" placeholder="cth: 45.0"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('protein_harian') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('protein_harian')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Frekuensi Makan <span class="text-red-500">*</span></label>
                                        <input type="number" name="frekuensi_makan" value="{{ old('frekuensi_makan') }}" placeholder="x / hari"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('frekuensi_makan') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('frekuensi_makan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <!-- Diare, Sanitasi, Imunisasi  -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Riwayat Diare <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input type="number" name="riwayat_diare" value="{{ old('riwayat_diare') }}" placeholder="Bulan ini"
                                                class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition pr-10 @error('riwayat_diare') border-red-500 @else border-gray-200 @enderror" required>
                                            <span class="absolute right-3 top-2 text-gray-400 text-sm">x</span>
                                        </div>
                                        @error('riwayat_diare')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Sanitasi Layak <span class="text-red-500">*</span></label>
                                        <select name="sanitasi_layak" class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('sanitasi_layak') border-red-500 @else border-gray-200 @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Ya" {{ old('sanitasi_layak') == 'Ya' ? 'selected' : '' }}>Ya</option>
                                            <option value="Tidak" {{ old('sanitasi_layak') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                        </select>
                                        @error('sanitasi_layak')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Imunisasi <span class="text-red-500">*</span></label>
                                        <select name="imunisasi_lengkap" class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('imunisasi_lengkap') border-red-500 @else border-gray-200 @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Ya" {{ old('imunisasi_lengkap') == 'Ya' ? 'selected' : '' }}>Lengkap</option>
                                            <option value="Tidak" {{ old('imunisasi_lengkap') == 'Tidak' ? 'selected' : '' }}>Tidak Lengkap</option>
                                        </select>
                                        @error('imunisasi_lengkap')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <!--  Pendapatan & Risk Score  -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pendapatan Keluarga (Rp) <span class="text-red-500">*</span></label>
                                        <input type="number" name="pendapatan_keluarga" value="{{ old('pendapatan_keluarga') }}" placeholder="cth: 3000000"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition @error('pendapatan_keluarga') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('pendapatan_keluarga')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Risk Score Default <span class="text-red-500">*</span></label>
                                        <input type="number" step="0.1" name="risk_score" value="{{ old('risk_score', 0) }}"
                                            class="bg-gray-50 border rounded-lg w-full px-3 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition text-gray-500 @error('risk_score') border-red-500 @else border-gray-200 @enderror" required>
                                        @error('risk_score')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <!-- Action Buttons  -->
                                <div class="pt-6 mt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                                    <button type="reset" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition text-sm shadow-sm">
                                        Reset
                                    </button>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-8 rounded-lg transition text-sm shadow-md flex items-center">
                                       
                                        Mulai Prediksi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>