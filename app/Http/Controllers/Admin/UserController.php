<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StatusRequest;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Course;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $users) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = $request->string('busca')->trim()->toString();

        $users = User::query()
            ->with('course')
            ->when($search !== '', fn ($query) => $query->where(
                fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return $this->form(new User);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->users->create($request->validated());

        return redirect()->route('admin.users.index')->with('status', 'Usuário cadastrado.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return $this->form($user);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->users->update($user, $request->validated());

        return redirect()->route('admin.users.index')->with('status', 'Usuário atualizado.');
    }

    public function updateStatus(StatusRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('changeStatus', $user);

        $this->users->changeStatus($user, $request->isActive());

        return back()->with('status', $user->is_active ? 'Usuário ativado.' : 'Usuário inativado.');
    }

    private function form(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'courses' => Course::active()->orWhere('id', $user->course_id)->orderBy('name')->get(),
        ]);
    }
}
