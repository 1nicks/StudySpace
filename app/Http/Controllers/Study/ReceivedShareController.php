<?php

namespace App\Http\Controllers\Study;

use App\Enums\ShareStatus;
use App\Http\Controllers\Controller;
use App\Models\StudyItemShare;
use App\Services\StudySharingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Convites que a pessoa recebeu e itens que ela aceitou.
 */
class ReceivedShareController extends Controller
{
    public function __construct(private readonly StudySharingService $sharing) {}

    public function index(Request $request): View
    {
        return view('study.shared', [
            'emailVerified' => $request->user()->hasVerifiedEmail(),
            'invitations' => $this->sharing->pendingFor($request->user()),
            'shares' => $this->sharing->acceptedFor($request->user()),
        ]);
    }

    public function accept(StudyItemShare $share): RedirectResponse
    {
        Gate::authorize('respond', $share);

        $this->sharing->changeStatus($share, ShareStatus::Accepted);

        return $this->backToList("Convite aceito. “{$share->item->name}” está na sua lista.");
    }

    public function decline(StudyItemShare $share): RedirectResponse
    {
        Gate::authorize('respond', $share);

        $this->sharing->changeStatus($share, ShareStatus::Declined);

        return $this->backToList('Convite recusado.');
    }

    public function leave(StudyItemShare $share): RedirectResponse
    {
        Gate::authorize('leave', $share);

        $this->sharing->changeStatus($share, ShareStatus::Left);

        return $this->backToList("Você saiu de “{$share->item->name}”.");
    }

    private function backToList(string $status): RedirectResponse
    {
        return redirect()->route('study.shared')->with('status', $status);
    }
}
