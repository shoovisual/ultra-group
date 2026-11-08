<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Solution;
use Illuminate\View\View;

class SolutionController extends Controller
{
    public function index(): View
    {
        $phone = Setting::get('phone');
        $ppePhone = Setting::get('ppe_phone');

        return view('solutions', [
            'solutions' => Solution::ordered()->get(),
            'phone' => $phone,
            'phoneHref' => Setting::telHref($phone),
            'ppePhone' => $ppePhone,
            'ppePhoneHref' => Setting::telHref($ppePhone),
        ]);
    }
}
