<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\product;

use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index() : View
    {
        //coding untuk ambil data dari model yang namanya product
        $products = product::latest()->paginate(10);

        //coding buat ke interface (view)
        return view('products.index', compact('products'));
    }

    public function create() : view
    {
        #coding buat form tambah produk
        return view('products.tambahproduk');
    }

    public function store(request $request) : RedirectResponse
    {
        //untuk membuat validasi
        $request->validate([
            'txtnama' => 'required|max:20',
            'txtdeskripsi' => 'required|min:5',
            'txtstok' => 'required|numeric',
            'txtharga' => 'required|numeric'
        ]);

        //untuk menyimpan hasil data
        Product::create([
            'title' => $request->txtnama,
            'description' => $request->txtdeskripsi,
            'stock' => $request->txtstok,
            'price' => $request->txtharga
        ]);

        return redirect()->route('products.index');
    }

    public function edit(string $id) : View
    {
        //ini untuk ambil data ke model berdasarakan id (Primary Key)
        $products = product::findOrFail($id);

        //menuju interface untuk membawa data yang di dapat berdasarkan id
        return view('products.editproduct' ,compact('products'));
    }

    public function update(Request $request, $idupdate): RedirectResponse
    {
         //untuk membuat validasi
        $request->validate([
            'txtnama' => 'required|max:20',
            'txtdeskripsi' => 'required|min:5',
            'txtstok' => 'required|numeric',
            'txtharga' => 'required|numeric'
        ]);

        //mencari data yang akan di edit, berdasarkan id
        $products = product::findOrFail($idupdate);

        //untuk menyimpan hasil data setelah update
        $products->update([
            'title' => $request->txtnama,
            'description' => $request->txtdeskripsi,
            'stock' => $request->txtstok,
            'price' => $request->txtharga
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(string $id): RedirectResponse //agar tampilan tetep  diem ditempat, ketika melakukan aksi
    {
        $products = product::findOrFail($id);
        $products->delete();

        return redirect()->route('products.index');
    }

}