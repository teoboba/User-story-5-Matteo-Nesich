<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function change(Request $request, $locale)
    {
        if ($locale !== 'it' && $locale !== 'en') {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        return redirect()->back();
    }
}
