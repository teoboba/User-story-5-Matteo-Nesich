<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RevisorController extends Controller
{
    private function authorizeRevisor(Request $request): void
    {
        abort_unless($request->user()?->is_revisor, 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeRevisor($request);

        $announcement = Announcement::with('category', 'user')
            ->whereNull('is_accepted')
            ->oldest()
            ->first();

        return view('revisor.index', compact('announcement'));
    }

    public function accept(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorizeRevisor($request);

        $this->review($request, $announcement, true);

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Annuncio accettato.');
    }

    public function reject(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorizeRevisor($request);

        $this->review($request, $announcement, false);

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Annuncio rifiutato.');
    }

    public function undo(Request $request): RedirectResponse
    {
        $this->authorizeRevisor($request);

        $lastRevision = $request->session()->pull('last_revision');

        if (! $lastRevision) {
            return redirect()
                ->route('revisor.index')
                ->with('error', 'Non ci sono operazioni da annullare.');
        }

        $announcement = Announcement::find($lastRevision['announcement_id']);

        if (! $announcement || $announcement->revisor_id !== $request->user()->id) {
            return redirect()
                ->route('revisor.index')
                ->with('error', 'Ultima operazione non trovata.');
        }

        $announcement->update([
            'is_accepted' => null,
            'revisor_id' => null,
            'reviewed_at' => null,
        ]);

        return redirect()
            ->route('revisor.index')
            ->with('success', 'Ultima operazione annullata.');
    }

    private function review(Request $request, Announcement $announcement, bool $accepted): void
    {
        abort_unless(is_null($announcement->is_accepted), 404);

        $announcement->update([
            'is_accepted' => $accepted,
            'revisor_id' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $request->session()->put('last_revision', [
            'announcement_id' => $announcement->id,
            'action' => $accepted ? 'accepted' : 'rejected',
        ]);
    }
}
