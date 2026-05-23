<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use Illuminate\Http\Request;

use function Laravel\Prompts\title;

class BarangController extends Controller

{
        function index()
        {
            $list_barang = ["Buku", "Pensil", "Penghapus", "Spidol"];
            $title = "Daftar Barang";
            return view("barang.index", compact
            ("$list_barang", "title"));
            return view("barang.index", 
            [
                "list_barang" => $list_barang,
                "title" => $title


            ]);
        }   

        function create(){
 return view("barang.detail", ['title' => 'Tambah Barang']);

}

function edit(){
    return view("barang.detail", ['title' => 'Edit Barang']);
}

function update(){
     return view("barang.detail", ['title' => 'Update Barang']);
}
function store (Request $request){
    $barang = new Barang;
    $barang->nama_barang = $request->nama_barang;
    $barang->jumlah = $request->jumlah;
    $barang->status = $request->status;
    $barang->tgl_input = $request->tgl_input;
    $barang->save();

    return redirect()->route('barang.index');
}   

function delete(){
    return view("barang.detail", ['title' => 'Delete Barang']);
}


}


