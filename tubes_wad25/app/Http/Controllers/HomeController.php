<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Promo;

class HomeController extends Controller
{
    /**
     * HALAMAN LANDING (Customer belum login)
     * Route: /
     */
    public function landingPage()
    {
        // Ambil semua produk
        $products = Product::all();
        
        // Ambil promo yang masih aktif
        $promos = Promo::whereDate('tanggal_berakhir', '>=', now())->get();
        
        // Kirim ke view welcome.blade.php
        return view('welcome', compact('products', 'promos'));
    }
    
    /**
     * HALAMAN DASHBOARD USER (Customer sudah login)
     * Route: /home atau /dashboard-user
     */
    public function index()
    {
        // Ambil semua produk untuk ditampilkan
        $products = Product::all();
        
        // Kirim ke view home.blade.php
        return view('home', compact('products'));
    }
}