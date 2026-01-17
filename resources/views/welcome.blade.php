<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Rivan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .float-animation { animation: float 3s ease-in-out infinite; }
        .glass-effect { background: rgba(255,255,255,0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Logout Button -->
    <form action="/logout" method="POST" class="absolute top-4 right-4 z-50">
        @csrf
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition">
            Logout
        </button>
    </form>

    <nav class="fixed w-full z-40 glass-effect">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-black bg-gradient-to-r from-indigo-600 to-blue-500 bg-clip-text text-transparent italic">
                Rivan Juliandra
            </a>
            <div class="hidden md:flex space-x-8 font-medium">
                <a href="#home" class="hover:text-indigo-600 transition">Beranda</a>
                <a href="#projects" class="hover:text-indigo-600 transition">Proyek</a>
                <a href="#contact" class="hover:text-indigo-600 transition">Kontak</a>
            </div>
        </div>
    </nav>

    <section id="home" class="min-h-screen flex items-center justify-center pt-20">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1">
                <span class="text-indigo-600 font-bold tracking-widest uppercase text-sm italic">Fullstack Developer</span>
                <h1 class="text-5xl md:text-7xl font-extrabold mt-4 leading-tight">
                    Rivan <span class="text-indigo-600">Juliandra</span> Portofolio
                </h1>
                <p class="mt-6 text-slate-600 text-lg max-w-lg">
                    Spesialis dalam pembuatan aplikasi web modern dengan performa tinggi dan desain yang intuitif.
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a href="#projects" class="px-8 py-4 bg-slate-900 text-white rounded-2xl font-bold hover:bg-slate-800 transition shadow-lg">Lihat Karya</a>
                    <div class="flex items-center space-x-4">
                        <a href="https://github.com/rivanjuliandra462-bit/algoritma_pemograman" class="text-2xl text-slate-400 hover:text-indigo-600 transition transform hover:scale-125 duration-300">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="text-2xl text-slate-400 hover:text-indigo-600 transition transform hover:scale-125 duration-300">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="https://www.instagram.com/riipann.ig/" class="w-6 h-6 flex items-center justify-center hover:scale-125 transition duration-300">
                            <img src="{{ asset('images/ig.png') }}" alt="Instagram" class="w-6 h-6 object-contain opacity-60 hover:opacity-100 transition">
                        </a>
                    </div>
                </div>
            </div>

            <div class="order-1 md:order-2 flex justify-center">
                <div class="relative">
                    <div class="absolute -inset-4 bg-indigo-100 rounded-full blur-2xl opacity-70"></div>
                    <img src="{{ asset('images/profil.jpeg') }}" alt="Developer Portrait" loading="lazy"
                        class="relative rounded-3xl w-72 md:w-96 h-72 md:h-96 object-cover shadow-2xl float-animation border-4 border-white">
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-4xl font-bold">Proyek Terbaru</h2>
                    <p class="text-slate-500 mt-2">Beberapa pekerjaan yang saya selesaikan baru-baru ini.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="group relative overflow-hidden rounded-3xl bg-slate-100 border border-slate-200 transition-all hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=500&q=80"
                        class="w-full h-60 object-cover opacity-90 group-hover:scale-110 transition duration-500" alt="Project 1">
                    <div class="p-6">
                        <span class="text-xs font-bold text-indigo-600 uppercase">Laravel • Vue.js</span>
                        <h3 class="text-xl font-bold mt-2">E-Commerce Platform</h3>
                        <p class="text-slate-600 text-sm mt-3">Sistem toko online dengan manajemen stok otomatis dan integrasi kurir.</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-3xl bg-slate-100 border border-slate-200 transition-all hover:-translate-y-2">
                    <img src="{{ asset('images/cw.jpg') }}"
                        class="w-full h-60 object-cover opacity-90 group-hover:scale-110 transition duration-500" alt="Project 2">
                    <div class="p-6">
                        <span class="text-xs font-bold text-indigo-600 uppercase">Hanya iseng</span>
                        <h3 class="text-xl font-bold mt-2">Viral</h3>
                        <p class="text-slate-600 text-sm mt-3">Analisis data real-time dengan grafik interaktif untuk manajemen bisnis.</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-3xl bg-slate-100 border border-slate-200 transition-all hover:-translate-y-2">
                    <img src="{{ asset('images/laravel.jpeg') }}"
                        class="w-full h-60 object-cover opacity-90 group-hover:scale-110 transition duration-500" alt="Project 3">
                    <div class="p-6">
                        <span class="text-xs font-bold text-indigo-600 uppercase">Pengguna Laravel</span>
                        <h3 class="text-xl font-bold mt-2">Laravel</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-24">
        <div class="max-w-4xl mx-auto px-6 bg-indigo-900 rounded-[3rem] p-12 text-white shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-indigo-700 rounded-full opacity-30"></div>
            <div class="relative z-10 text-center">
                <h2 class="text-4xl font-bold mb-6">Siap Memulai Sesuatu?</h2>
                <p class="text-indigo-200 text-lg mb-10 max-w-xl mx-auto">Saya selalu terbuka untuk diskusi proyek atau kolaborasi menarik lainnya.</p>
                <form action="/contact" method="POST" class="flex flex-col gap-4 max-w-md mx-auto">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Lengkap" required
                        class="p-4 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <input type="email" name="email" placeholder="Email Anda" required
                        class="p-4 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <textarea name="message" placeholder="Ceritakan proyek Anda..." required
                        class="p-4 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-xl transition">
                        Kirim Sekarang
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="py-12 text-center text-slate-400 border-t border-slate-200">
        <p>&copy; 2025-2026 di buat oleh Rivan Juliandra <i class="fas fa-heart text-red-500"></i></p>
    </footer>

</body>
</html>
