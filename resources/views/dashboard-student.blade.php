<x-layout title="Painel">
    @if (! $course)
        <x-page-header title="Painel" />
        <p>Sua conta ainda não está vinculada a um curso. Procure um administrador.</p>
    @else
        <x-page-header :title="$course->name" />

        @unless ($course->is_active)
            <p>Este curso está inativo no StudySpace. Suas disciplinas continuam disponíveis para consulta.</p>
        @endunless

        @forelse ($subjectsByTerm as $term => $subjects)
            <section class="panel p-3 p-md-4 mb-3">
                <h2 class="h5">{{ $term === 0 ? 'Sem período definido' : "{$term}º período" }}</h2>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="w-50">Disciplina</th>
                                <th scope="col" class="w-25">Código</th>
                                <th scope="col" class="w-25">Carga horária</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subjects as $subject)
                                <tr>
                                    <td>{{ $subject->name }}</td>
                                    <td>{{ $subject->code ?? 'Não informado' }}</td>
                                    <td>{{ $subject->workload_hours ? "{$subject->workload_hours} h" : 'Não informada' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <p>As disciplinas do seu curso ainda não foram cadastradas.</p>
        @endforelse
    @endif
</x-layout>
