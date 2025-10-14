<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

use Session;
use Redirect;

class BarangController extends Controller
{
    // Tampilkan semua barang
    public function index()
    {
        return view('data_barang.index');
    }

    // Tampilkan form tambah barang
    public function create()
    {
    }

    // Simpan data barang baru
    public function store(Request $request)
    {
       
    }

    // Tampilkan detail barang
    public function show($id)
    {
       
    }

    // Tampilkan form edit barang
    public function edit($id)
    {
        
    }

    // Update data barang
    public function update(Request $request, $id)
    {
       
    }

    // Hapus data barang
    public function destroy($id)
    {
       
    }
}
