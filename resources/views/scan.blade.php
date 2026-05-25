@php
use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Struk - Deteksi Otomatis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-md mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-t-xl p-4 shadow">
        <h1 class="text-xl font-bold">📷 Scan Struk</h1>
        <p class="text-sm text-gray-500">Pindai struk belanja sekarang</p>
    </div>

    <!-- Area Scan -->
    <div class="bg-white p-4 shadow mt-1">
        <!-- Preview Gambar -->
        <div id="previewArea" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center mb-4 hidden">
            <img id="previewImage" class="max-w-full h-auto mx-auto rounded-lg">
            <button id="ubahFoto" class="text-blue-500 text-sm mt-2">📷 Ganti foto</button>
        </div>

        <!-- Tombol Upload -->
        <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer hover:bg-gray-50 transition"
             onclick="document.getElementById('fileInput').click()">
            <div class="text-4xl mb-2">📸</div>
            <p class="text-gray-500">Klik untuk upload gambar struk</p>
            <p class="text-xs text-gray-400 mt-1">Support: JPG, PNG (max 2MB)</p>
            <input type="file" id="fileInput" accept="image/*" class="hidden" onchange="previewFile(this)">
        </div>

        <!-- Hasil Deteksi (Simulasi) -->
        <div id="hasilDeteksi" class="mt-4 hidden">
            <div class="bg-green-50 rounded-lg p-4">
                <div class="flex justify-between items-center mb-3">
                    <span class="font-bold text-green-800">✅ Total Terdeteksi</span>
                    <span class="text-2xl font-bold text-green-700" id="totalTerdeteksi">Rp 94.000</span>
                </div>
                <div class="text-sm text-green-700">
                    <span id="itemCount">5</span> item terdeteksi
                </div>
                <div class="text-xs text-gray-500 mt-2 bg-white p-2 rounded">
                    📋 Item yang terdeteksi:<br>
                    • Beras 2kg: Rp 25.000<br>
                    • Minyak Goreng 1L: Rp 18.000<br>
                    • Telur 10pcs: Rp 20.000<br>
                    • Gula 1kg: Rp 15.000<br>
                    • Susu UHT 1L: Rp 16.000
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-4 flex gap-3">
            <button id="lanjutkanBtn" class="bg-green-600 text-white flex-1 py-3 rounded-lg font-bold hidden"
                    onclick="lanjutKeForm()">
                ➡️ Lanjutkan ke Form
            </button>
            <button id="scanUlangBtn" class="bg-gray-300 text-gray-700 flex-1 py-3 rounded-lg font-bold hidden"
                    onclick="resetScan()">
                🔄 Scan Ulang
            </button>
        </div>

        <a href="/" class="block text-center mt-4 text-blue-500">← Kembali ke Beranda</a>
    </div>

    <!-- Contoh Struk -->
    <div class="bg-white rounded-xl p-4 shadow mt-4">
        <div class="text-center">
            <p class="font-bold text-sm">TOKO MAJU</p>
            <p class="text-xs text-gray-500">Jl. Merdeka No. 123 Jakarta</p>
            <hr class="my-2">
            <p class="text-xs">No. Struk: 123456789</p>
            <p class="text-xs">Tanggal: 25/05/2024 10:30</p>
            <hr class="my-2">
            <p class="text-xs">Beras 2kg : 1 x 25.000</p>
            <p class="text-xs">Minyak Goreng 1L : 1 x 18.000</p>
            <p class="text-xs">Telur 10pcs : 1 x 20.000</p>
            <p class="text-xs">Gula 1kg : 1 x 15.000</p>
            <p class="text-xs">Susu UHT 1L : 1 x 16.000</p>
            <hr class="my-2">
            <p class="font-bold">TOTAL: Rp 94.000</p>
            <p class="text-xs mt-2">Terima kasih, selamat berbelanja kembali</p>
        </div>
    </div>
</div>

<script>
    function previewFile(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('uploadArea').classList.add('hidden');
                document.getElementById('previewArea').classList.remove('hidden');
                document.getElementById('hasilDeteksi').classList.remove('hidden');
                document.getElementById('lanjutkanBtn').classList.remove('hidden');
                document.getElementById('scanUlangBtn').classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }

    function resetScan() {
        document.getElementById('fileInput').value = '';
        document.getElementById('uploadArea').classList.remove('hidden');
        document.getElementById('previewArea').classList.add('hidden');
        document.getElementById('hasilDeteksi').classList.add('hidden');
        document.getElementById('lanjutkanBtn').classList.add('hidden');
        document.getElementById('scanUlangBtn').classList.add('hidden');
    }

    function lanjutKeForm() {
        // Simpan data ke localStorage atau langsung redirect
        // Untuk demo, kita redirect ke form tambah
        window.location.href = "{{ route('form.tambah') }}";
    }
</script>

</body>
</html>