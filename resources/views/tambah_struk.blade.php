<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Struk Belanja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-md mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-t-xl p-4 shadow">
        <h1 class="text-xl font-bold">📄 Upload Struk</h1>
        <p class="text-sm text-gray-500">Masukkan data dari struk belanja</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-b-xl p-4 shadow mt-1 mb-20">
        <form action="{{ route('simpan.struk') }}" method="POST">
            @csrf

            <!-- Nama Toko -->
            <label class="block text-sm font-bold mb-1">Nama Toko</label>
            <input type="text" name="nama_toko" placeholder="Contoh: Toko Maju, Superindo, Alfamart" 
                   class="w-full p-3 border rounded-lg mb-3 focus:outline-none focus:ring-2 focus:ring-green-500" required>

            <!-- Tanggal & Waktu -->
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-sm font-bold mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full p-3 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Waktu</label>
                    <input type="time" name="waktu" class="w-full p-3 border rounded-lg" required>
                </div>
            </div>

            <!-- Total Harga -->
            <label class="block text-sm font-bold mb-1">Total Harga (Rp)</label>
            <input type="number" name="total_harga" placeholder="Contoh: 94000" 
                   class="w-full p-3 border rounded-lg mb-3 focus:outline-none focus:ring-2 focus:ring-green-500" required>

            <!-- Detail Item -->
            <label class="block text-sm font-bold mb-1">Detail Item</label>
            <textarea name="item_details" rows="4" 
                      placeholder="Contoh:&#10;Beras 2kg : 1 x 25.000&#10;Minyak Goreng 1L : 1 x 18.000&#10;Telur 10pcs : 1 x 20.000" 
                      class="w-full p-3 border rounded-lg mb-3 focus:outline-none focus:ring-2 focus:ring-green-500" required></textarea>

            <!-- Kategori -->
            <label class="block text-sm font-bold mb-1">Kategori</label>
            <select name="kategori" class="w-full p-3 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="Belanja kebunian">🛒 Belanja kebunian</option>
                <option value="Makanan & Minuman">🍔 Makanan & Minuman</option>
                <option value="Transportasi">🚗 Transportasi</option>
                <option value="Lainnya">📦 Lainnya</option>
            </select>

            <!-- Tombol -->
            <button type="submit" class="bg-green-600 text-white w-full py-3 rounded-lg font-bold text-lg">
                💾 Simpan ke Riwayat
            </button>
            
            <a href="/" class="block text-center mt-3 text-blue-500">← Kembali ke Beranda</a>
        </form>
    </div>

    <!-- Preview Struk (opsional) -->
    <div class="bg-white rounded-xl p-4 shadow mt-4">
        <div class="text-center text-gray-400 text-sm">
            <p>📸 Tips: Scan struk dulu, lalu isi form ini</p>
            <p class="text-xs mt-1">Pastikan nominal dan tanggal sesuai</p>
        </div>
    </div>
</div>

</body>
</html>