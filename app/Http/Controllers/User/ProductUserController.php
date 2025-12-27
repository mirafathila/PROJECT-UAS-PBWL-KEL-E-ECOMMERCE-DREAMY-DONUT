<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductUserController extends Controller
{
    public function index()
    {
        $products = Product::all(); // ambil semua produk
        return view('products.index', compact('products'));
    }
}
