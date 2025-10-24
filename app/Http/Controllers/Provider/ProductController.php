<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        $products = Product::where('status', 'active')
            ->select(['id', 'name', 'description', 'sku', 'wholesale_price', 'retail_price', 'category'])
            ->orderBy('name')
            ->get();

        return view('provider.products.index', compact('products'));
    }
}