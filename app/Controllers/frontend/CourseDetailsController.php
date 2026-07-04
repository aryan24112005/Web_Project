<?php

namespace App\Controllers\frontend;

use App\Controllers\BaseController;

class CourseDetailsController extends BaseController
{
    public function index()
    {
        return view('frontend/pages/course-details');
    }
}