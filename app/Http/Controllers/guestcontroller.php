<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class guestcontroller extends Controller
{
    public function index(){
        return view('guest.dashboardguest');
    } 
}
