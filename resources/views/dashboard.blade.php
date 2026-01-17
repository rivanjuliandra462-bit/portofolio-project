<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen p-10">
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <table class="w-full bg-white rounded shadow overflow-hidden">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="p-4">#</th>
                <th class="p-4">Nama</th>
                <th class="p-4">Email</th>
                <th class="p-4">Pesan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $index => $contact)
                <tr class="@if($index % 2 == 0) bg-slate-100 @endif">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4">{{ $contact->name }}</td>
                    <td class="p-4">{{ $contact->email }}</td>
                    <td class="p-4">{{ $contact->message }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
