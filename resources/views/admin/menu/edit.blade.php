<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Menu</h1>
        
        <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="mb-4">
                <label class="block font-bold mb-1">Nama Menu</label>
                <input type="text" name="name" value="{{ $menu->name }}" class="w-full border p-2 rounded" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-bold mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border p-2 rounded" required>{{ $menu->description }}</textarea>
            </div>
            
            <div class="mb-4">
                <label class="block font-bold mb-1">Harga</label>
                <input type="number" name="price" value="{{ $menu->price }}" class="w-full border p-2 rounded" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-bold mb-1">Nama File Gambar</label>
                <input type="text" name="image" value="{{ $menu->image }}" class="w-full border p-2 rounded" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-bold mb-1">Signature?</label>
                <select name="is_signature" class="w-full border p-2 rounded">
                    <option value="0" {{ $menu->is_signature == 0 ? 'selected' : '' }}>Tidak</option>
                    <option value="1" {{ $menu->is_signature == 1 ? 'selected' : '' }}>Ya</option>
                </select>
            </div>
            
            <button type="submit" class="bg-green-800 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('admin.menu.index') }}" class="ml-2 text-gray-600">Batal</a>
        </form>
    </div>
</body>
</html>