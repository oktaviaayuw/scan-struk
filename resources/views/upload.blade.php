<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Struk - Deteksi Otomatis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-xl mx-auto bg-white rounded-xl shadow overflow-hidden">
    <div class="bg-green-600 p-4 text-white">
        <h1 class="text-xl font-bold">📷 Upload Struk</h1>
        <p class="text-sm text-green-100">Upload foto struk untuk mendeteksi total harga otomatis.</p>
    </div>

    <div class="p-4">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('upload.detect') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="block text-sm font-bold mb-2">Pilih foto struk</label>
            <input type="file" name="gambar_struk" accept="image/*" required class="w-full p-3 border rounded mb-4">

            <p class="text-sm text-gray-500 mb-4">Hanya format JPG/PNG dengan ukuran maksimal 5MB.</p>
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition">Upload & Deteksi</button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            <a href="{{ route('home') }}" class="text-blue-600 hover:underline">← Kembali ke dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
