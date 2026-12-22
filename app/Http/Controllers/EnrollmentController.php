<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Http\Requests\EnrollmentRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    public function update(EnrollmentRequest $request, Subject $subject): RedirectResponse
    {
        $status = $request->status();

        // Desmarcar também atualiza a linha: nada é apagado (RN-13).
        $request->user()->enrollments()->updateOrCreate(['subject_id' => $subject->id], ['status' => $status]);

        return redirect()->route('dashboard')->withFragment("disciplina-{$subject->id}")->with('status', match ($status) {
            EnrollmentStatus::NotTaken => "{$subject->name} voltou para não cursada.",
            EnrollmentStatus::InProgress => "{$subject->name} marcada como cursando.",
            EnrollmentStatus::Completed => "{$subject->name} marcada como concluída.",
        });
    }
}
