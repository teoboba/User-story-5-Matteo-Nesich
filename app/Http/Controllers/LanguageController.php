<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function change(Request $request, string $locale): RedirectResponse
    {
        if ($locale !== 'it' && $locale !== 'en') {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        return redirect()->back();
    }
}
