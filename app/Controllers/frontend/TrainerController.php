<?php

namespace App\Controllers\frontend;

use App\Controllers\BaseController;

class TrainerController extends BaseController
{
    public function index()
    {
        return view('frontend/pages/trainer');
    }
}