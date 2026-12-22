<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountPhotoController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\MaterialDownloadController;
use App\Http\Controllers\Study\ReceivedShareController;
use App\Http\Controllers\Study\StudyItemAccessController;
use App\Http\Controllers\Study\StudyItemController;
use App\Http\Controllers\SubjectController as StudentSubjectController;
use Illuminate\Support\Facades\Route;

Route::resourceVerbs(['create' => 'cadastrar', 'edit' => 'editar']);

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('cadastro', [RegisterController::class, 'create'])->name('register');
    Route::post('cadastro', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');

    Route::get('entrar', [LoginController::class, 'create'])->name('login');
    Route::post('entrar', [LoginController::class, 'store'])->name('login.store');

    Route::get('esqueci-a-senha', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('esqueci-a-senha', [ForgotPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.email');

    Route::get('redefinir-senha/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('redefinir-senha', [ResetPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.update');
});

Route::post('sair', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('painel', DashboardController::class)->name('dashboard');
    Route::patch('painel/disciplinas/{subject}', [EnrollmentController::class, 'update'])->name('enrollments.update');

    // Sempre a conta de quem está conectado, por isso sem identificador no endereço.
    Route::get('conta', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('conta', [AccountController::class, 'update'])->name('account.update');
    Route::get('conta/foto', [AccountPhotoController::class, 'show'])->name('account.photo');
    Route::delete('conta/foto', [AccountPhotoController::class, 'destroy'])->name('account.photo.destroy');

    // Exigem entrar na conta: o link sozinho não confirma nada. O nome verification.verify é o que o Laravel usa no e-mail.
    Route::post('confirmar-email', [EmailVerificationController::class, 'send'])->middleware('throttle:5,60,confirmacao')->name('verification.send');
    Route::get('confirmar-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])->name('verification.verify');

    Route::get('disciplinas/{subject}', [StudentSubjectController::class, 'show'])->name('subjects.show');
    Route::get('materiais/{material}/arquivo', MaterialDownloadController::class)->name('materials.download');

    // Itens pessoais. Só a remoção reversível existe, sem rota de exclusão.
    Route::name('study.')->group(function () {
        Route::controller(StudyItemController::class)->group(function () {
            Route::get('disciplinas/{subject}/meus-materiais', 'index')->name('index');
            Route::get('disciplinas/{subject}/meus-materiais/removidos', 'removed')->name('removed');
            Route::get('disciplinas/{subject}/meus-materiais/cadastrar', 'create')->name('create');
            Route::post('disciplinas/{subject}/meus-materiais', 'store')->middleware('throttle:60,1,itens')->name('store');

            Route::get('meus-materiais/{item}', 'show')->name('items.show');
            Route::get('meus-materiais/{item}/arquivo', 'download')->name('items.download');
            Route::get('meus-materiais/{item}/editar', 'edit')->name('items.edit');
            Route::put('meus-materiais/{item}', 'update')->name('items.update');
            Route::patch('meus-materiais/{item}/remover', 'remove')->name('items.remove');
            Route::patch('meus-materiais/{item}/restaurar', 'restore')->withTrashed()->name('items.restore');
        });

        Route::controller(StudyItemAccessController::class)->group(function () {
            Route::get('meus-materiais/{item}/acesso', 'index')->name('access.index');
            Route::post('meus-materiais/{item}/acesso', 'store')->middleware('throttle:30,60,convites')->name('access.store');
            Route::patch('meus-materiais/{item}/acesso/{share}/retirar', 'revoke')->scopeBindings()->name('access.revoke');
        });

        Route::controller(ReceivedShareController::class)->group(function () {
            Route::get('compartilhados', 'index')->name('shared');
            Route::patch('compartilhados/{share}/aceitar', 'accept')->name('invitations.accept');
            Route::patch('compartilhados/{share}/recusar', 'decline')->name('invitations.decline');
            Route::patch('compartilhados/{share}/sair', 'leave')->name('shared.leave');
        });
    });

    // Sem rota de exclusão: registros são apenas inativados.
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('cursos', CourseController::class)
            ->except(['show', 'destroy'])->parameters(['cursos' => 'course'])->names('courses');
        Route::patch('cursos/{course}/situacao', [CourseController::class, 'updateStatus'])->name('courses.status');

        Route::resource('disciplinas', SubjectController::class)
            ->except(['show', 'destroy'])->parameters(['disciplinas' => 'subject'])->names('subjects');
        Route::patch('disciplinas/{subject}/situacao', [SubjectController::class, 'updateStatus'])->name('subjects.status');

        // Dentro de admin.subjects para o menu manter Disciplinas como a seção atual.
        Route::controller(MaterialController::class)->name('subjects.materials.')->group(function () {
            Route::get('disciplinas/{subject}/materiais', 'index')->name('index');
            Route::get('disciplinas/{subject}/materiais/cadastrar', 'create')->name('create');
            Route::post('disciplinas/{subject}/materiais', 'store')->name('store');
            Route::get('materiais/{material}/editar', 'edit')->name('edit');
            Route::put('materiais/{material}', 'update')->name('update');
            Route::patch('materiais/{material}/situacao', 'updateStatus')->name('status');
            Route::patch('materiais/{material}/ordem', 'move')->name('move');
        });

        Route::resource('usuarios', UserController::class)
            ->except(['show', 'destroy'])->parameters(['usuarios' => 'user'])->names('users');
        Route::patch('usuarios/{user}/situacao', [UserController::class, 'updateStatus'])->name('users.status');
    });
});
