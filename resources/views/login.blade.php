<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Scan Struk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

<div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="bg-green-600 p-6 text-center">
        <h1 class="text-2xl font-bold text-white">📷 Scan Struk</h1>
        <p class="text-green-100">Aplikasi Pengeluaran Otomatis</p>
    </div>
    
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Login Admin</h2>
        
        @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm">
            {{ $errors->first() }}
        </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">Email</label>
                <input type="email" name="email" value="admin@scanstruk.com" 
                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">Password</label>
                <input type="password" name="password" value="admin123"
                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <button type="submit" class="bg-green-600 text-white w-full py-3 rounded-lg font-bold">
                🔓 Login
            </button>
        </form>
        
        <div class="mt-4 text-center text-sm text-gray-500">
            Demo: admin@scanstruk.com / admin123
        </div>
    </div>
</div>

</body>
</html>