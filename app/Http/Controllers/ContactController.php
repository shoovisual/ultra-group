<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $named = Catalog::findByName($request->query('interest'));
        $website = Setting::get('website');

        return view('contact', [
            'interest' => old('interest', $named['name'] ?? ''),
            'phone' => Setting::get('phone'),
            'phoneHref' => Setting::telHref(Setting::get('phone')),
            'email' => Setting::get('email'),
            'city' => Setting::get('city'),
            'address' => Setting::get('address'),
            'postalLine' => trim(Setting::get('po_box').', '.Setting::get('city'), ', '),
            'country' => Setting::get('country'),
            'websiteHref' => filled($website) ? (str_starts_with($website, 'http') ? $website : 'https://'.$website) : null,
            'websiteLabel' => filled($website) ? preg_replace('#^https?://#', '', $website) : null,
        ]);
    }
}
