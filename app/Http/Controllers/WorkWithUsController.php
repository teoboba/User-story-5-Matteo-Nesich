<?php

namespace App\Http\Controllers;

use App\Mail\RevisorRequestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WorkWithUsController extends Controller
{
    public function create()
    {
        return view('work-with-us');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $user = $request->user();
        $message = $request->message;
        $adminEmail = config('mail.from.address');

        Mail::to($adminEmail)->send(new RevisorRequestMail($user, $message));

        return redirect()
            ->route('work-with-us.create')
            ->with('success', __('ui.request_sent'));
    }
}
