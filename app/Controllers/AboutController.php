<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'About — LaundryMate',
        ];

        return view('about/index', $data);
    }
}