<?php

namespace App\Http\Controllers;

use App\Mail\RevisorRequestMail;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class WorkWithUsController extends Controller
{
    public function create(): View
    {
        return view('work-with-us');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $user = $request->user();
        $message = $validated['message'];
        $adminEmail = config('mail.from.address');

        Mail::to($adminEmail)->send(new RevisorRequestMail($user, $message));

        return redirect()
            ->route('work-with-us.create')
            ->with('success', 'Richiesta inviata correttamente.');
    }
}
