<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'name' => 'Headset Gaming RGB',
                'price' => 150000,
            ],
            [
                'name' => 'Keyboard Mechanical',
                'price' => 350000,
            ],
            [
                'name' => 'Mouse Wireless',
                'price' => 120000,
            ],
        ];

        return view('produk.index', compact('products'));
    }
}
