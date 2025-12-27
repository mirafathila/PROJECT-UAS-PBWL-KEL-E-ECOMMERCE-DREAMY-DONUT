<?php

namespace App\Http\Controllers;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('checkout.index', compact('cart'));
    }
}
