<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;

class GuestController extends Controller
{
    /**
     * Halaman Home (/).
     */
    public function index()
    {
        return view('Guest.home');
    }
}
