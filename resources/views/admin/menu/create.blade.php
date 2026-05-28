<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Tambah Menu Baru</h1>
        
        <form action="{{ route('admin.menu.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block font-bold mb-1">Nama Menu</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border p-2 rounded" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-1">Harga (tanpa titik/rupiah)</label>
                <input type="number" name="price" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-1">Nama File Gambar (contoh: kopi.jpg)</label>
                <input type="text" name="image" class="w-full border p-2 rounded" required>
                <p class="text-xs text-gray-400 mt-1">Pastikan gambar sudah ada di folder public/img/</p>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-1">Signature?</label>
                <select name="is_signature" class="w-full border p-2 rounded">
                    <option value="0">Tidak</option>
                    <option value="1">Ya</option>
                </select>
            </div>
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('admin.menu.index') }}" class="ml-2 text-gray-600">Batal</a>
        </form>
    </div>
</body>
</html>