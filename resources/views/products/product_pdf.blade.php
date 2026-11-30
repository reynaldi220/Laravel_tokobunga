<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Produk MyFlorist</title>
        <style>
            body {
                font-family: sans-serif;
                font-size: 12px;
                color: #333333;
            }
            .header {
                text-align: center;
                margin-bottom: 25px;
                border-bottom: 3px solid coral;
                padding-bottom: 10px;
            }
            .title {
                font-size: 18px;
                font-weight: bold;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th {
                background-color: #f2f2f2;
                font-weight: bold;
                border: 1px solid #ddd;
                padding: 8px;
            }
            td {
                border: 1px solid #ddd;
                padding: 8px;
            }
            .text-center {
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title">LAPORAN DATA PRODUK MYFLORIST</div>
            <p>Dicetak secara otomatis oleh sistem</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Produk</th>
                    <th>Harga Barang</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $key => $p)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $p->nama_barang }}</td>
                        <td>Rp. {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $p->stok }}</td>
                        <td>{{ $p->deskripsi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>