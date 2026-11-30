<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Item</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="p-4">
    @include('navbar') 
    <h1 class="text-2xl font-bold mb-5">Tabel Item MyFlorist</h1>
    <div class="flex gap-2 mb-5 ">
        <button onclick="toggle_modal()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Item
        </button>
        <a href="{{ route ('products.pdf')}}" class="bg-red-500 text-white px-4 py-2 rounded font-medium flex items-center gap-1 hover:bg-red-700 transition">
            <span class="material-icons text-sm">picture_as_pdf</span>Simpan Sebagai PDF

        </a>
    </div>
    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    
    
    
    <table class="table-auto w-full mt-5">
        <thead>
            <tr class="bg-gray-300">
                <th class="border p-2">Nama Item</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Deskripsi</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td class="border p-2">{{ $p->nama_barang }}</td>
                    <td class="border p-2">Rp. {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="border p-2">{{ $p->stok }}</td>
                    <td class="border p-2">{{ $p->deskripsi }}</td>
                    <td class="border p-2 text-center">
                        <div class="flex items-center justify-center gap-4">
                            <!-- Tombol Edit -->
                            <button type="button" onclick='toggle_edit(@json($p))' class="text-green-500 hover:text-green-700 font-medium">
                                <span class="material-icons">edit</span>
                            </button>

                            <!-- Tombol Hapus (Memicu Modal Hapus) -->
                            <button type="button" onclick='toggle_delete(@json($p))' class="text-red-600 hover:text-red-800 font-medium">
                                <span class="material-icons">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Modal Tambah Item -->
    <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
            <form action="{{ route('products.store') }}" method="post">
                @csrf
                <label for="nama_barang" class="block mb-1 text-sm font-medium">Nama Barang</label>     
                <input type="text" id="nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="harga" class="block mb-1 text-sm font-medium">Harga</label>
                <input type="number" id="harga" name="harga" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="stok" class="block mb-1 text-sm font-medium">Stok</label>
                <input type="number" id="stok" name="stok" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="deskripsi" class="block mb-1 text-sm font-medium">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>
                
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="toggle_modal()" class="px-4 py-2 text-gray-500 hover:text-gray-700">Batal</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-2xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Item -->
    <div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">Edit Item</h2>
            <form id="form-edit" method="post">
                @csrf
                @method('PUT')
                <label for="edit_nama_barang" class="block mb-1 text-sm font-medium">Nama Barang</label>     
                <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="edit_harga" class="block mb-1 text-sm font-medium">Harga</label>
                <input type="number" id="edit_harga" name="harga" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="edit_stok" class="block mb-1 text-sm font-medium">Stok</label>
                <input type="number" id="edit_stok" name="stok" class="w-full border p-2 mb-3 rounded" required>
                
                <label for="edit_deskripsi" class="block mb-1 text-sm font-medium">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>
                
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="document.getElementById('modal-edit-item').classList.replace('flex','hidden')" class="px-4 py-2 text-gray-500 hover:text-gray-700">Batal</button>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-2xl">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus Item (Destroy) -->
    <div id="modal-hapus-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
            <h2 class="text-lg font-bold mb-2 text-red-600">Hapus Item</h2>
            <p class="text-sm text-gray-600 mb-4">
                Apakah Anda yakin ingin menghapus <strong id="hapus_nama_barang"></strong>? Data yang dihapus tidak dapat dikembalikan.
            </p>
            <form id="form-hapus" method="post">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" onclick="document.getElementById('modal-hapus-item').classList.replace('flex','hidden')" class="px-4 py-2 text-gray-500 hover:text-gray-700">Batal</button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-2xl">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('form-edit').action = '/products/' + item.id;
            document.getElementById('edit_nama_barang').value = item.nama_barang;
            document.getElementById('edit_harga').value = item.harga;
            document.getElementById('edit_stok').value = item.stok;
            document.getElementById('edit_deskripsi').value = item.deskripsi;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function toggle_delete(item) {
            const modal = document.getElementById('modal-hapus-item');
            // Mengarahkan form ke route products.destroy (/products/{id})
            document.getElementById('form-hapus').action = '/products/' + item.id;
            document.getElementById('hapus_nama_barang').textContent = item.nama_barang;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    </script>
</body>
</html> 