<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .glass-card { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 20px; }
    </style>
</head>
<body class="p-10 text-white font-sans">
    <div class="max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>
        
        <div class="glass-card p-8">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Nama Produk</label>
                    <input type="text" name="name" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-2">Harga</label>
                    <input type="number" name="price" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" class="w-full bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-white"></textarea>
                </div>
                <button type="submit" class="w-full bg-white text-indigo-600 font-bold py-2 rounded-lg hover:bg-opacity-90 transition">Simpan Produk</button>
            </form>
        </div>
    </div>
</body>
</html>