<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationTestController extends Controller
{
    public function index(): View
    {
        return view('test.location');
    }
}