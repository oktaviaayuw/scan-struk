<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Deteksi Otomatis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-md mx-auto bg-white rounded-xl shadow overflow-hidden">
    <div class="bg-green-600 p-4">
        <h1 class="text-white font-bold text-lg">✅ Hasil Deteksi Otomatis</h1>
    </div>

    <div class="p-4">
        <div class="bg-green-50 rounded-lg p-4 text-center mb-4">
            <p class="text-sm text-gray-600">Total terdeteksi dari gambar:</p>
            <p class="text-4xl font-bold text-green-700">Rp {{ number_format($detectedTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500 mt-1">✨ Deteksi otomatis berhasil!</p>
        </div>

        <img src="{{ asset('storage/' . $path) }}" class="w-full rounded-lg border mb-4">

        <form action="{{ route('save.detected') }}" method="POST">
            @csrf
            <input type="hidden" name="gambar_path" value="{{ $path }}">
            <input type="hidden" name="total_harga" value="{{ $detectedTotal }}">
            
            <label class="block text-sm font-bold mb-1">Nama Toko</label>
            <input type="text" name="nama_toko" required class="w-full p-2 border rounded mb-3">
            
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-sm font-bold mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Waktu</label>
                    <input type="time" name="waktu" value="{{ date('H:i') }}" required class="w-full p-2 border rounded">
                </div>
            </div>
            
            <label class="block text-sm font-bold mb-1">Kategori</label>
            <select name="kategori" class="w-full p-2 border rounded mb-3">
                <option>Belanja kebunian</option>
                <option>Makanan & Minuman</option>
                <option>Transportasi</option>
                <option>Lainnya</option>
            </select>
            
            <label class="block text-sm font-bold mb-1">Detail Item (opsional)</label>
            <textarea name="item_details" rows="2" class="w-full p-2 border rounded mb-4" placeholder="Otomatis terdeteksi dari gambar"></textarea>
            
            <button type="submit" class="bg-green-600 text-white w-full py-3 rounded-lg font-bold">
                💾 Simpan ke Riwayat
            </button>
        </form>
    </div>
</div>

</body>