<?php

namespace App\Controllers\frontend;

use App\Controllers\BaseController;

class AboutController extends BaseController
{
    public function index()
    {
        return view('frontend/pages/about');
    }
}