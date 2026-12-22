@props(['subject', 'status'])

{{-- Cada botão envia a situação de destino. O que já está marcado volta para "não cursada". --}}
<span class="grade-state">{{ $status === App\Enums\EnrollmentStatus::NotTaken ? '' : $status->label() }}</span>
<form class="grade-marks" method="POST" action="{{ route('enrollments.update', $subject) }}" data-progress-form>
    @csrf
    @method('PATCH')
    @foreach ([App\Enums\EnrollmentStatus::InProgress, App\Enums\EnrollmentStatus::Completed] as $option)
        @php($pressed = $status === $option)

        <button type="submit" class="grade-mark" name="status" value="{{ $pressed ? App\Enums\EnrollmentStatus::NotTaken->value : $option->value }}" data-mark="{{ $option->value }}" aria-pressed="{{ $pressed ? 'true' : 'false' }}" title="{{ $pressed ? 'Desmarcar' : 'Marcar' }}">
            <x-icon :name="$option === App\Enums\EnrollmentStatus::Completed ? 'completed' : 'in-progress'" />
            <span class="visually-hidden">{{ $option->label() }}: {{ $subject->name }}</span>
        </button>
    @endforeach
</form>
