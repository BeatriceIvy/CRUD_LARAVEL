<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .glass-card { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 20px; }
    </style>
</head>
<body class="p-10 text-white font-sans">
    <div class="max-w-lg mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('products.index') }}" class="text-sm bg-white bg-opacity-20 px-4 py-1 rounded-full">← Kembali</a>
            <h1 class="text-2xl font-bold">Edit Produk</h1>
        </div>
        
        <div class="glass-card p-8">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Harga</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white">{{ $product->description }}</textarea>
                </div>

                <button type="submit" class="w-full bg-yellow-400 text-indigo-900 font-bold py-2 rounded-lg hover:bg-yellow-300 transition shadow-lg">
                    Update Produk
                </button>
            </form>
        </div>
    </div>
</body>
</html>