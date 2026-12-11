<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\transaction_detail;
use App\Models\product;
use App\Models\transaction;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Exists;
use Symfony\Contracts\Service\Attribute\Required;

class TransactionController extends Controller
{
    //Tampilan form transaksi pada index
    public function index(){
        $products = product::where([['stok','>',0]])->get();
        return view('transactions.index', compact('products'));
    }
    public function history(){
        $history = transaction::with('details.product')->latest()->get();
        return view('transactions.history', compact('history'));
    }
    public function store(Request $request){
        //Validasi INput
        $request->validate(
            [
                'product_id'=>'required|exists:products,id',
                'qty'=>'required|numeric|min:1'
            ]
        );

        //ambil produk dengan id yang di pilih
        $product = product::findOrFail($request->product_id);

        //cek apakah stok mencukupi 
        // jika tidak kirim pesan
        if ($product->stok < $request->qty) {
            return back()->withErrors(['qty_error','Stok Tidak Mencukupi']);
        }

        //eksekusi simpan Transaksi menggunakan db Transaction
        DB::transaction(function() use($request, $product){
            //create data transaksi
            $subtotal =$product->harga * $request->qty;
            $no_nota = 'TRX -'. strtoupper(uniqid());

            $transaction = transaction::create([
                'no_nota'=>$no_nota,
                'total_harga'=>$subtotal,
            ]);

            //create detail Transaksi
            transaction_detail::create([
                'transaction_id'=>$transaction->id,
                'product_id'=>$product->id,
                'qty'=> $request->qty,
                'harga_satuan'=> $product->harga,
                'subtotal'=> $subtotal,
            ]);

            //potong stok
            $product->decrement('stok',$request->qty);
            
        });
        // arahkan ke halaman form dengan pesan sukses
        return redirect()->route('transactions.index')->with('success','transaksi berhasil disimpan');
    }
}
