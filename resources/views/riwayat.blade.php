<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Struk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-4xl mx-auto bg-white rounded-xl shadow overflow-hidden">
    <div class="bg-green-600 p-4 text-white flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <div>
            <h1 class="text-xl font-bold">📋 Riwayat Struk</h1>
            <p class="text-sm text-green-100">Semua struk yang tersimpan dalam sistem.</p>
        </div>
        <a href="{{ route('home') }}" class="bg-white text-green-700 px-4 py-2 rounded-lg font-semibold hover:bg-green-50">Kembali ke Dashboard</a>
    </div>

    <div class="p-4">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($struks->isEmpty())
            <div class="text-center text-gray-500 py-16">
                <p class="text-lg font-semibold">Belum ada riwayat struk.</p>
                <p class="text-sm mt-2">Upload struk pertama Anda untuk menyimpan data pengeluaran.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($struks as $struk)
                    <div class="border rounded-xl p-4 shadow-sm bg-gray-50">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
                            <div>
                                <h2 class="font-bold text-lg">{{ $struk->nama_toko }}</h2>
                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($struk->tanggal)->format('d M Y') }} • {{ $struk->waktu }}</p>
                                <p class="text-sm text-gray-500">Kategori: {{ $struk->kategori }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-700 text-xl">Rp {{ number_format($struk->total_harga, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">ID: {{ $struk->id }}</p>
                            </div>
                        </div>

                        @if($struk->gambar_path)
                            <img src="{{ asset('storage/' . $struk->gambar_path) }}" alt="Struk {{ $struk->id }}" class="mt-4 rounded-lg border">
                        @endif

                        @if($struk->item_details)
                            <div class="mt-4 p-3 bg-white rounded-lg border text-sm text-gray-700">
                                <p class="font-semibold mb-2">Detail Item</p>
                                <p>{{ $struk->item_details }}</p>
                            </div>
                        @endif

                        <div class="mt-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                            <form action="{{ route('hapus', $struk->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus struk ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

</body>
</html>
