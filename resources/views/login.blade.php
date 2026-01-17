<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portofolio Rivan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-slate-100">
    <form action="/login" method="POST" class="bg-white p-10 rounded-xl shadow-lg w-96">
        @csrf
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
        @if($errors->any())
            <p class="text-red-500 mb-4">{{ $errors->first() }}</p>
        @endif
        <input type="email" name="email" placeholder="Email" required class="w-full p-4 mb-4 rounded border">
        <input type="password" name="password" placeholder="Password" required class="w-full p-4 mb-4 rounded border">
        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded hover:bg-indigo-700 transition">Login</button>
    </form>
</body>
</html>
