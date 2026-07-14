<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                </div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    {{ __('Riwayat Prediksi Stunting') }}
                </h2>
            </div>
            <a href="{{ route('stunting.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-5 rounded-lg text-sm shadow-md transition-all flex items-center group">
                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Prediksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Alert Sukses -->
            @if (session('success'))
                <div
                    class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-lg mb-6 text-sm shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-0 sm:p-6 text-gray-900">

                    <!-- Pembungkus Tabel -->
                    <div class="overflow-x-auto relative sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead
                                class="text-xs text-gray-500 uppercase bg-gray-50/50 border-b border-gray-200 tracking-wider">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-semibold">No</th>
                                    <th scope="col" class="px-6 py-4 font-semibold whitespace-nowrap">Tanggal Prediksi
                                    </th>
                                    <th scope="col" class="px-6 py-4 font-semibold">Nama Balita</th>
                                   
                                    <th scope="col" class="px-6 py-4 font-semibold text-center">Hasil Prediksi</th>
                                   
                                    <th scope="col" class="px-6 py-4 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($predictions as $prediction)
                                    <tr class="bg-white hover:bg-gray-50/80 transition-colors">
                                        <!-- No -->
                                        <td class="px-6 py-4 text-gray-500 font-medium">
                                            {{ $predictions->firstItem() + $loop->index }}
                                        </td>

                                        <!-- Tanggal -->
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                            {{ $prediction->created_at->format('d M Y') }}
                                            <span
                                                class="text-gray-400 text-xs block">{{ $prediction->created_at->format('H:i') }}
                                                WIB</span>
                                        </td>

                                        <!-- Nama -->
                                        <td class="px-6 py-4 font-bold text-gray-800">
                                            {{ $prediction->nama_balita ?: 'Tanpa Nama' }}
                                        </td>

    

                                        <!-- LOGIKA WARNA HASIL PREDIKSI  -->
                                        <td class="px-6 py-4 text-center">
                                            @php
                                                $status = strtolower($prediction->prediction_status);

                                                // Jika statusnya mengandung kata "tidak" atau "normal", maka BUKAN stunting
                                                if (str_contains($status, 'tidak') || str_contains($status, 'normal')) {
                                                    $isStunting = false;
                                                } else {
                                                    // Jika tidak ada kata penolakan/normal, maka kita anggap stunting/berisiko
                                                    $isStunting = true;
                                                }
                                            @endphp

                                            @if($isStunting)
                                                <!-- Jika Stunting -->
                                                <div
                                                    class="inline-flex items-center px-3 py-1.5 rounded-full gap-x-2 text-red-700 bg-red-50 border border-red-200 shadow-sm">
                                                    <span class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></span>
                                                    <span
                                                        class="text-xs font-bold tracking-wide whitespace-nowrap uppercase">{{ $prediction->prediction_status }}</span>
                                                </div>
                                            @else
                                                <!-- Jika Tidak Stunting / Normal -->
                                                <div
                                                    class="inline-flex items-center px-3 py-1.5 rounded-full gap-x-2 text-emerald-700 bg-emerald-300 border border-emerald-400 shadow-sm">
                                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                                    <span
                                                        class="text-xs font-bold tracking-wide whitespace-nowrap uppercase">{{ $prediction->prediction_status }}</span>
                                                </div>
                                            @endif
                                        </td>

                                        

                                        <!-- Aksi -->
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('stunting.show', $prediction->id) }}"
                                                class="inline-flex items-center justify-center bg-white border border-gray-200 text-gray-700 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 font-semibold py-1.5 px-3 rounded-lg text-xs shadow-sm transition">
                                                Lihat Laporan
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Jika Kosong -->
                                    <tr>
                                        <td colspan="7" class="px-6 py-16 text-center text-gray-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <div class="bg-gray-50 p-4 rounded-full mb-3">
                                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <p class="text-lg font-bold text-gray-700">Belum ada riwayat</p>
                                                <p class="text-sm text-gray-500 mt-1 mb-5">Anda belum pernah melakukan
                                                    prediksi tumbuh kembang balita.</p>
                                                <a href="{{ route('stunting.create') }}"
                                                    class="bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold py-2 px-5 rounded-lg transition border border-blue-200 shadow-sm">
                                                    + Buat Prediksi Sekarang
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($predictions->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $predictions->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>