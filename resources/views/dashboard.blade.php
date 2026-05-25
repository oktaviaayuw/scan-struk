<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Scan Struk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 pb-20">

<div class="max-w-md mx-auto bg-white shadow-lg min-h-screen">
    <div class="bg-green-600 text-white p-4">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">Hai, Admin!</h1>
                <p class="text-sm">Kelola pengeluaran otomatis</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-green-700 px-3 py-1 rounded text-sm">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="p-4 border-b">
        <p class="text-gray-500 text-sm">Total Pengeluaran</p>
        <p class="text-3xl font-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        <div class="flex gap-4 mt-2 text-sm">
            <span>📊 {{ $jumlahTransaksi }} transaksi</span>
            <span>💰 Rata-rata Rp {{ number_format($rataRata, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="p-4">
        <a href="{{ route('upload') }}" class="bg-blue-500 text-white block text-center py-3 rounded-xl font-bold text-lg">
            📷 Upload & Scan Otomatis
        </a>
        <p class="text-xs text-center text-gray-400 mt-2">
            ✨ Cukup upload foto struk, total harga terdeteksi otomatis!
        </p>
    </div>

    <div class="p-4">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-bold text-lg">📋 Riwayat Terbaru</h2>
            <a href="{{ route('riwayat') }}" class="text-blue-500 text-sm">Lihat Semua →</a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-3 text-sm">✅ {{ session('success') }}</div>
        @endif

        @foreach($struks->take(5) as $struk)
        <div class="bg-gray-50 p-3 rounded-lg mb-2">
            <div class="flex justify-between">
                <div class="font-bold">{{ $struk->nama_toko }}</div>
                <div class="font-bold text-green-700">Rp {{ number_format($struk->total_harga, 0, ',', '.') }}</div>
            </div>
            <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($struk->tanggal)->format('d M Y') }} • {{ $struk->waktu }}</div>
            <div class="text-xs text-gray-400">{{ $struk->kategori }}</div>
        </div>
        @endforeach

        @if($struks->count() == 0)
        <div class="text-center text-gray-400 py-8">
            🧾 Belum ada struk<br>
            Upload struk pertama sekarang!
        </div>
        @endif
    </div>
</div>

</body>
</html>