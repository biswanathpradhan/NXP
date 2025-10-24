<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index()
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your provider profile.');
        }

        $inventory = Inventory::where('provider_id', $provider->id)
            ->with('product')
            ->orderBy('product_id')
            ->get();

        return view('provider.inventory.index', compact('inventory'));
    }
}