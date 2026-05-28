<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Kelola Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">☕ Kelola Menu Amor de Koffie</h1>
        
        <a href="{{ route('admin.menu.create') }}" class="bg-green-800 text-white px-4 py-2 rounded mb-6 inline-block hover:bg-green-700">+ Tambah Menu Baru</a>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Nama Menu</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 font-medium">{{ $menu->name }}</td>
                        <td class="p-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="p-3">
                            @if($menu->is_signature)
                                <span class="bg-yellow-200 text-yellow-800 text-xs px-2 py-1 rounded">Signature</span>
                            @else
                                <span class="bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded">Regular</span>
                            @endif
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.menu.edit', $menu->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">Edit</a>
                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>