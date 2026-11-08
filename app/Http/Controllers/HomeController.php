<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'solutions' => Solution::ordered()->limit(3)->get(),
        ]);
    }
}
