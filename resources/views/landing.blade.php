<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StuntPredict</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fafcfb;
        }

        .shadow-soft {
            box-shadow: 0 8px 24px rgba(0, 128, 128, 0.06);
        }

        .bg-gradient-subtle {
            background: linear-gradient(145deg, #f0fdfa 0%, #ecfdf5 100%);
        }
    </style>
</head>

<body>

    <!-- ========== NAVBAR ========== -->
    <header class="fixed top-0 left-0 w-full bg-white/80 backdrop-blur-md border-b border-teal-100/50 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 flex items-center justify-between h-16">
            <a href="#" class="flex items-center gap-2">
                <span class="text-2xl font-bold text-teal-700 tracking-tight">StuntPredict</span>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="#edukasi" class="hover:text-teal-600 transition">Edukasi</a>
                <a href="#pencegahan" class="hover:text-teal-600 transition">Pencegahan</a>
                <!-- (login/dashboard) -->
                @auth
                    <a href="{{ route('stunting.create') }}"
                        class="ml-2 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-full text-sm transition shadow-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="ml-2 bg-white border border-teal-300 text-teal-700 hover:bg-teal-50 px-4 py-2 rounded-full text-sm transition">Login
                        </a>
                @endauth
            </nav>
            <!-- mobile toggle  -->
            <div class="md:hidden flex items-center gap-2">
                @auth
                    <a href="{{ route('stunting.create') }}"
                        class="bg-teal-600 text-white px-3 py-1.5 rounded-full text-xs font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="border border-teal-300 text-teal-700 px-3 py-1.5 rounded-full text-xs font-medium">Login</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ========== HERO ========== -->
    <section class="relative pt-28 pb-16 md:pt-36 md:pb-24 px-5 bg-gradient-subtle overflow-hidden">
        <div class="max-w-5xl mx-auto text-center relative z-10 mt-20 mb-10">

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold leading-tight text-gray-800">
                <span class="block">Lindungi Masa Depan Anak,</span>
                <span class="block text-teal-600">Deteksi Stunting Sejak Dini</span>
            </h1>
            <p class="mt-5 max-w-2xl mx-auto text-gray-600 text-lg sm:text-xl leading-relaxed">
                Gunakan teknologi machine learning untuk memprediksi potensi stunting pada balita.
                Langkah kecil hari ini untuk generasi sehat esok.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                @auth
                    <a href="{{ route('stunting.create') }}"
                        class="bg-teal-600 hover:bg-teal-700 text-white font-semibold px-8 py-3.5 rounded-full shadow-lg shadow-teal-200 transition duration-200 flex items-center gap-2">
                        Prediksi Sekarang
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-teal-600 hover:bg-teal-700 text-white font-semibold px-8 py-3.5 rounded-full shadow-lg shadow-teal-200 transition duration-200 flex items-center gap-2">
                        Login untuk prediksi
                    </a>
                @endauth
                <a href="#edukasi"
                    class="bg-white/80 backdrop-blur-sm border border-teal-200 hover:border-teal-400 text-gray-700 font-medium px-8 py-3.5 rounded-full shadow-sm transition">Pelajari
                    Lebih Lanjut</a>
            </div>
        </div>
        <!-- dekorasi lingkaran -->
        <div class="absolute -top-12 -right-12 w-64 h-64 bg-teal-200/30 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-emerald-200/20 rounded-full blur-3xl pointer-events-none">
        </div>
    </section>

    <!-- ========== EDUKASI  ========== -->
    <section id="edukasi" class="py-16 md:py-20 px-5 bg-white">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center mt-10 mb-20">
            <div class="mt-20">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight">Apa Itu <span
                        class="text-teal-700">Stunting?</span></h2>
                <div class="mt-5 space-y-4 text-gray-600 text-base md:text-lg leading-relaxed">
                    <p><strong class="text-gray-800">Stunting</strong> adalah gangguan pertumbuhan pada anak balita
                        akibat kekurangan gizi kronis, sehingga tinggi badan anak tidak sesuai usianya. Kondisi ini
                        terjadi sejak dalam kandungan hingga awal kehidupan.</p>
                    <p>Stunting tidak hanya mempengaruhi tinggi badan, tetapi juga perkembangan otak, daya tahan tubuh,
                        dan meningkatkan risiko penyakit metabolik di masa dewasa.</p>
                </div>
            </div>
            <div class="flex justify-center md:justify-end">
                <div
                    class="w-full max-w-sm h-64 md:h-72 bg-gradient-to-br from-teal-100 to-emerald-100 rounded-3xl flex items-center justify-center shadow-inner border border-white/30">
                    <img src="{{ asset('images/image_stunting.png') }}" alt="Ilustrasi Stunting"
                        class="w-48 md:w-56 rounded-md shadow-md">
                </div>
            </div>
        </div>
    </section>

    <!-- ========== PENCEGAHAN ========== -->
    <section id="pencegahan" class="py-16 md:py-20 px-5 bg-gray-50/80">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Cara Mencegah Stunting</h2>
            <p class="mt-3 max-w-2xl mx-auto text-gray-500 text-base md:text-lg">
                Cegah stunting dengan menerapkan pola hidup sehat sejak masa kehamilan hingga anak berusia dua tahun
                melalui empat langkah penting berikut.</p>
            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <!-- card 1 -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-soft border border-gray-100 hover:shadow-lg transition duration-200">
                    <div
                        class="w-12 h-12 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-xl font-bold mb-4">
                        1</div>
                    <h3 class="text-lg font-bold text-gray-800">Nutrisi Lengkap Saat Hamil</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">Ibu hamil harus mengonsumsi makanan bergizi
                        seimbang dengan protein hewani dan suplemen Tablet Tambah Darah (TTD) untuk cegah anemia.</p>
                </div>
                <!-- card 2 -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-soft border border-gray-100 hover:shadow-lg transition duration-200">
                    <div
                        class="w-12 h-12 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-xl font-bold mb-4">
                        2</div>
                    <h3 class="text-lg font-bold text-gray-800">ASI Eksklusif 6 Bulan</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">Berikan ASI murni tanpa tambahan makanan atau
                        minuman hingga bayi 6 bulan, lalu lanjutkan dengan MPASI bergizi.</p>
                </div>
                <!-- card 3 -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-soft border border-gray-100 hover:shadow-lg transition duration-200">
                    <div
                        class="w-12 h-12 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-xl font-bold mb-4">
                        3</div>
                    <h3 class="text-lg font-bold text-gray-800">Lengkapi Imunisasi</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">Pastikan anak mendapat imunisasi dasar dan
                        lanjutan tepat waktu untuk cegah infeksi yang mengganggu penyerapan gizi.</p>
                </div>
                <!-- card 4 -->
                <div
                    class="bg-white rounded-2xl p-6 shadow-soft border border-gray-100 hover:shadow-lg transition duration-200">
                    <div
                        class="w-12 h-12 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-xl font-bold mb-4">
                        4</div>
                    <h3 class="text-lg font-bold text-gray-800">Terapkan PHBS</h3>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">Terapkan Perilaku Hidup Bersih dan Sehat
                        dengan mencuci tangan, gunakan air bersih, dan jaga sanitasi untuk cegah diare dan infeksi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CTA ========== -->
    <div class="bg-teal-700 py-14 px-5">
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-white leading-snug">
                    Punya data tumbuh kembang? <br class="sm:hidden">
                    <span class="text-teal-200">Cek potensi stunting sekarang.</span>
                </h2>
            </div>
            <div>
                <a href="{{ route('stunting.create') }}"
                    class="inline-flex whitespace-nowrap bg-white text-teal-700 hover:bg-teal-50 font-semibold px-7 py-3.5 rounded-full shadow-md transition items-center gap-2">
                    Prediksi Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- ========== FOOTER ========== -->
    <footer class="bg-gray-100 border-t border-gray-200 py-12 px-5">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row items-center justify-between mb-8">
                <div>
                    <span class="text-xl font-bold text-teal-700">StuntPredict</span>
                    <p class="text-gray-600 text-sm mt-1">Teknologi untuk kesehatan anak Indonesia</p>
                </div>
                <div class="flex gap-8 mt-6 md:mt-0 text-sm font-medium">
                    <a href="#" class="text-gray-600 hover:text-teal-600 transition">Tentang</a>
                    <a href="#" class="text-gray-600 hover:text-teal-600 transition">Kontak</a>
                    <a href="#" class="text-gray-600 hover:text-teal-600 transition">Kebijakan</a>
                </div>
            </div>
            <div class="border-t border-gray-200 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} StuntPredict · Untuk masa depan yang lebih baik</p>
            </div>
        </div>
    </footer>

    <!-- smooth behavior -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>

</html>