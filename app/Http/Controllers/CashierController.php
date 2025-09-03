<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function show()
    {
        // misalnya datanya manual dulu
        $clientName = "Bachtiar Nobal";

        // kirim ke view strukdb.blade.php
        return view('strukdb', compact('clientName'));
    }
}
