<?php

namespace App\Http\Controllers\Study;

use App\Enums\ShareStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Study\InvitationRequest;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Services\StudySharingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * O dono escolhe quem vê um item.
 */
class StudyItemAccessController extends Controller
{
    public function __construct(private readonly StudySharingService $sharing) {}

    public function index(StudyItem $item): View
    {
        Gate::authorize('manage', $item);

        return view('study.access', [
            'item' => $item,
            'shares' => $item->shares()->with('user')->latest('invited_at')->latest('id')->get(),
            // Quem entrou por uma pasta acima também vê o item, e o dono precisa saber.
            'inherited' => $this->sharing->grantsFor($item)
                ->reject(fn (StudyItemShare $share) => $share->study_item_id === $item->id),
        ]);
    }

    public function store(InvitationRequest $request, StudyItem $item): RedirectResponse
    {
        $email = $request->validated('email');
        $this->sharing->invite($item, $email);

        return redirect()->route('study.access.index', $item)
            ->with('status', "Convite registrado para {$email}. Se a pessoa já tiver conta, ele aparece no StudySpace dela.");
    }

    public function revoke(StudyItem $item, StudyItemShare $share): RedirectResponse
    {
        Gate::authorize('manage', $item);
        abort_unless(in_array($share->status, [ShareStatus::Pending, ShareStatus::Accepted], true), 404);

        $wasPending = $share->status === ShareStatus::Pending;
        $this->sharing->changeStatus($share, ShareStatus::Revoked);

        return redirect()->route('study.access.index', $item)
            ->with('status', $wasPending ? 'Convite cancelado.' : 'Acesso retirado.');
    }
}
