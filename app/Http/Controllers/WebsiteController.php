<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home() {
        return view('website.home');
    }

    public function about() {
        return view('website.about');
    }

    public function products() {
        return view('website.products');
    }

    public function processing() {
        return view('website.processing');
    }

    public function gallery() {
        return view('website.gallery');
    }

    public function contact() {
        return view('website.contact');
    }
}
