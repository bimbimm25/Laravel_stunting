<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
            {{ __('Selamat Datang, ') }} {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Bagian Kartu Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Card 1: Total Prediksi -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                    <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Balita Diperiksa</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalPrediksi }}</p>
                    </div>
                </div>

                <!-- Card 2: Indikasi Stunting -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                    <div class="p-4 rounded-full bg-red-100 text-red-600 mr-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Terindikasi Stunting</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stunting }}</p>
                    </div>
                </div>

                <!-- Card 3: Normal -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center">
                    <div class="p-4 rounded-full bg-green-100 text-green-600 mr-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Pertumbuhan Normal</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $normal }}</p>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: MENU CEPAT & INFORMASI -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Akses Cepat -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                    <div class="p-6 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900">Akses Cepat</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('stunting.create') }}"
                            class="flex flex-col items-center justify-center p-6 bg-teal-50 border border-teal-100 rounded-xl hover:bg-teal-100 transition group">
                            <div class="bg-teal-600 text-white p-3 rounded-full mb-3 group-hover:scale-110 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-teal-900">Buat Prediksi Baru</span>
                            <span class="text-xs text-teal-600 mt-1 text-center">Input data tumbuh kembang balita</span>
                        </a>

                        <a href="{{ route('stunting.index') }}"
                            class="flex flex-col items-center justify-center p-6 bg-blue-50 border border-blue-100 rounded-xl hover:bg-blue-100 transition group">
                            <div class="bg-blue-600 text-white p-3 rounded-full mb-3 group-hover:scale-110 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <span class="font-semibold text-blue-900">Lihat Riwayat</span>
                            <span class="text-xs text-blue-600 mt-1 text-center">Cek laporan dan hasil analisis</span>
                        </a>
                    </div>
                </div>

                <!-- Kenali Tanda Stunting -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Kenali Tanda Stunting
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-red-50 border-l-4 border-red-400 rounded-r-xl">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                    
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">Tinggi Badan di Bawah Standar</p>
                                    <p class="text-xs text-gray-600">Kurang dari standar usia sebayanya</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-xl">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                                
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">Perkembangan Otak Terhambat</p>
                                    <p class="text-xs text-gray-600">Kemampuan kognitif dan belajar menurun</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-orange-50 border-l-4 border-orange-400 rounded-r-xl">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">Sistem Imun Lemah</p>
                                    <p class="text-xs text-gray-600">Mudah sakit dan infeksi berulang</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-blue-50 border-l-4 border-blue-400 rounded-r-xl">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-gray-800">Kurang Aktif & Interaksi</p>
                                    <p class="text-xs text-gray-600">Kurang responsif dan malas bergerak</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl">
                            <p class="text-xs text-gray-700 text-center font-medium">
                                 Segera konsultasikan ke posyandu jika menemukan tanda-tanda di atas!
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>