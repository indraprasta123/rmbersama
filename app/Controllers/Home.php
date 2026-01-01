<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // if (!session()->get('loginUser')) {
        //     return redirect()->to('/loginUser');
        // }
        return view('user/home'); // pastikan view ini ada
    }
    public function about()
    {
        return view('user/about');
    }
    public function checkOut()
    {
        return view('user/checkout');
    }
}
