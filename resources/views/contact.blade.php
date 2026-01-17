<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Portofolio Rivan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-xl shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Hubungi Saya</h2>

        @if(session('success'))
            <p class="text-green-500 mb-4">{{ session('success') }}</p>
        @endif

        <form action="/contact" method="POST" class="flex flex-col gap-4">
            @csrf
            <input type="text" name="name" placeholder="Nama Lengkap" required class="p-4 rounded border">
            <input type="email" name="email" placeholder="Email Anda" required class="p-4 rounded border">
            <textarea name="message" placeholder="Ceritakan proyek Anda..." required class="p-4 rounded border"></textarea>
            <button type="submit" class="bg-indigo-600 text-white py-3 rounded hover:bg-indigo-700 transition">Kirim Sekarang</button>
        </form>
    </div>
</body>
</html>
