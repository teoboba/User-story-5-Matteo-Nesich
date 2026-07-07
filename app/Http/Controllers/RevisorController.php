<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RevisorController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! $user->is_revisor) {
            abort(403);
        }

        $announcement = Announcement::with('category', 'user')
            ->whereNull('is_accepted')
            ->orderBy('created_at', 'asc')
            ->first();

        return view('revisor.index', [
            'announcement' => $announcement,
        ]);
    }

    public function accept(Request $request, Announcement $announcement): RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_revisor) {
            abort(403);
        }

        if (! is_null($announcement->is_accepted)) {
            abort(404);
        }

        $announcement->is_accepted = true;
        $announcement->revisor_id = $user->id;
        $announcement->reviewed_at = now();
        $announcement->save();

        $request->session()->put('last_revision', [
            'announcement_id' => $announcement->id,
            'action' => 'accepted',
        ]);

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Annuncio accettato.');
    }

    public function reject(Request $request, Announcement $announcement): RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_revisor) {
            abort(403);
        }

        if (! is_null($announcement->is_accepted)) {
            abort(404);
        }

        $announcement->is_accepted = false;
        $announcement->revisor_id = $user->id;
        $announcement->reviewed_at = now();
        $announcement->save();

        $request->session()->put('last_revision', [
            'announcement_id' => $announcement->id,
            'action' => 'rejected',
        ]);

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Annuncio rifiutato.');
    }

    public function undo(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_revisor) {
            abort(403);
        }

        $lastRevision = $request->session()->pull('last_revision');

        if (! $lastRevision) {
            return redirect()
                ->route('revisor.index')
                ->with('error', 'Non ci sono operazioni da annullare.');
        }

        $announcement = Announcement::find($lastRevision['announcement_id']);

        if (! $announcement || $announcement->revisor_id !== $user->id) {
            return redirect()
                ->route('revisor.index')
                ->with('error', 'Ultima operazione non trovata.');
        }

        $announcement->is_accepted = null;
        $announcement->revisor_id = null;
        $announcement->reviewed_at = null;
        $announcement->save();

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Ultima operazione annullata.');
    }
}
