<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
        }
    </style>
</head>
<body class="p-10 font-sans text-white">

    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Manage Products</h1>
            <a href="{{ route('products.create') }}" class="bg-white text-indigo-600 px-6 py-2 rounded-full font-semibold shadow-lg hover:bg-opacity-90 transition">
                + Tambah Produk
            </a>
        </div>

        <div class="glass-card overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-white border-opacity-20">
                        <th class="p-4 uppercase text-sm font-semibold">Nama Produk</th>
                        <th class="p-4 uppercase text-sm font-semibold">Harga</th>
                        <th class="p-4 uppercase text-sm font-semibold">Deskripsi</th>
                        <th class="p-4 uppercase text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="border-b border-white border-opacity-10 hover:bg-white hover:bg-opacity-5 transition">
                        <td class="p-4">{{ $product->name }}</td>
                        <td class="p-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="p-4">{{ $product->description }}</td>
                        <td class="p-4 flex gap-2">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-300 hover:underline"><button class="bg-yellow-500 text-white px-4 py-2 rounded-md">Edit</button></a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center opacity-70 italic">Belum ada data produk nih, bro.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>