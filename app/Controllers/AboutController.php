<?php

namespace App\Controllers;

class AboutController extends BaseController
{
    public function index(): string
    {
        return view('adminViews/about', ['title' => 'About — LaundryMate']);
    }
}