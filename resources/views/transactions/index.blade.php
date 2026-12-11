<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="bg-gray-100">
    @include('navbar')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow-sm mt-10">
        <h1 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">
                shopping_cart
            </span> Input Transaksi
        </h1>
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded text-sm mb-4">
                {{ session('success') }}
            </div>
        @endif
        @error('qty_error')
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-2 rounded text-sm mb-4">
                {{ $message }}
            </div>    
        @enderror
        <form action="{{ route('transaction.store') }}" method="post">
            @csrf

            <label for="product_id" class="text-gray-800 block mb-1">Pilih Barang</label>
            <select name="product_id" id="product_id" class="w-full border p-2 mb-4 rounded bg-amber-100 focus:bg-white">
                <option value="">-- Pilih Item --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama_barang }} (stok: {{ $p->stok }}) - Rp {{ number_format($p->harga,0,',','.') }}
                    </option>
                @endforeach
            </select>

            <label for="qty" class="text-gray-800 block mb-1">Jumlah (Qty)</label>
            <input type="number" name="qty" id="qty" min="1" value="1" class="w-full border p-2 mb-5 rounded bg-amber-100 focus:bg-white">

            <button type="submit" class="bg-blue-600 hover:bg-emerald-600 text-white w-full py-2.5 rounded font-medium flex items-center justify-center gap-1">
                <span class="material-icons text-lg">save</span> Simpan Transaksi
            </button>
        </form>
    </div>
</body>
</html>