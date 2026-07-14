<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📄 {{ __('Laporan Hasil Prediksi') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('stunting.index') }}"
                    class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2 px-4 rounded-lg text-sm shadow-sm transition">
                    &larr; Kembali
                </a>
                <!-- Tombol Cetak Sederhana -->
                <button onclick="window.print()"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg text-sm shadow-sm transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Cetak Laporan
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Alert Sukses (Muncul jika baru saja disubmit dari form) -->
            @if (session('success'))
                <div
                    class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-6 text-sm shadow-sm flex items-center print:hidden">
                    <span class="mr-2">✅</span> {{ session('success') }}
                </div>
            @endif

            <!-- KOTAK LAPORAN UTAMA -->
            <div
                class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-100 print:shadow-none print:border-none">

                <!-- KOP LAPORAN (Bagian Atas) -->
                <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Hasil Analisis Tumbuh Kembang</h3>
                        <p class="text-sm text-gray-500">ID Prediksi:
                            #{{ str_pad($stunting->id, 5, '0', STR_PAD_LEFT) }} |
                            {{ $stunting->created_at->format('d F Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Petugas Pemeriksa</p>
                        <p class="font-medium text-gray-900">{{ $stunting->predicted_by }}</p>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <!-- SECTION KESIMPULAN HASIL (Hero Result) -->
                    @php
                        $status = strtolower($stunting->prediction_status);
                        // Logika: Jika mengandung kata 'tidak' atau 'normal', maka warnanya hijau
                        $isNormal = str_contains($status, 'tidak') || str_contains($status, 'normal');
                    @endphp

                    <div
                        class="mb-8 p-6 rounded-xl border {{ $isNormal ? 'bg-emerald-200 border-emerald-400' : 'bg-red-50 border-red-200' }} text-center">
                        <p
                            class="text-sm font-semibold uppercase tracking-wide {{ $isNormal ? 'text-emerald-700' : 'text-red-700' }} mb-1">
                            Status Prediksi 
                        </p>
                        <h1 class="text-3xl font-extrabold {{ $isNormal ? 'text-emerald-900' : 'text-red-900' }} mb-2">
                            {{ $stunting->prediction_status }}
                        </h1>

                        <div
                            class="inline-flex items-center justify-center px-4 py-1 rounded-full bg-white bg-opacity-70 text-sm font-medium border {{ $isNormal ? 'text-emerald-800 border-emerald-300' : 'text-red-800 border-red-300' }}">
                            Probabilitas Stunting:
                            <span
                                class="ml-1 font-bold">{{ $stunting->probability_stunting_percent !== null ? $stunting->probability_stunting_percent . '%' : 'Tidak Tersedia' }}</span>
                        </div>
                    </div>

                    <!-- GRID DATA INPUTAN -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <!-- Kolom Kiri: Identitas & Riwayat Lahir -->
                        <div>
                            <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider border-b pb-2 mb-4">Data
                                Balita & Kelahiran</h4>
                            <dl class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Nama Balita</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->nama_balita ?: 'Tanpa Nama' }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Usia</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->usia_bulan }} Bulan</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Jenis Kelamin</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $stunting->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-100">
                                    <dt class="text-gray-500">Berat Lahir</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->berat_lahir_kg }} Kg</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Panjang Lahir</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->panjang_lahir_cm }} Cm</dd>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-100">
                                    <dt class="text-gray-500">Tinggi Ibu</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->tinggi_ibu_cm }} Cm</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Kolom Kanan: Gizi & Lingkungan -->
                        <div>
                            <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider border-b pb-2 mb-4">
                                Pemenuhan Gizi & Sanitasi</h4>
                            <dl class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">ASI Eksklusif (0-6 Bulan)</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->asi_eksklusif }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Frekuensi Makan</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->frekuensi_makan }} Kali/Hari
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Estimasi Protein Harian</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->protein_harian }} Gram</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Imunisasi Lengkap</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->imunisasi_lengkap }}</dd>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-100">
                                    <dt class="text-gray-500">Riwayat Diare (Bulan Terakhir)</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->riwayat_diare }} Kali</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Akses Sanitasi Layak</dt>
                                    <dd class="font-medium text-gray-900">{{ $stunting->sanitasi_layak }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Pendapatan Keluarga</dt>
                                    <dd class="font-medium text-gray-900">Rp
                                        {{ number_format($stunting->pendapatan_keluarga, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tambahan Style CSS khusus untuk fitur Print / Cetak layar -->
            <style>
                @media print {
                    body * {
                        visibility: hidden;
                    }

                    .max-w-4xl,
                    .max-w-4xl * {
                        visibility: visible;
                    }

                    .max-w-4xl {
                        position: absolute;
                        left: 0;
                        top: 0;
                        width: 100%;
                    }

                    .print\:hidden {
                        display: none !important;
                    }

                    .print\:shadow-none {
                        box-shadow: none !important;
                    }

                    .print\:border-none {
                        border: none !important;
                    }
                }
            </style>

        </div>
    </div>
</x-app-layout>