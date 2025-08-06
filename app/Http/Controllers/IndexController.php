<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('home');
    }
    public function services()
    {
        return view('layouts.pages.services');
    }
    public function about()
    {
        return view('layouts.pages.about');
    }
    public function contact()
    {
        return view('layouts.pages.contact');
    }
}
