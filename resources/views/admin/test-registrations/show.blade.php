@extends('layouts.admin')

@section('title', 'Résultat du Test TAUF')
@section('heading', 'Résultat de '.$result->name)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.quiz-results.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-tauf-green">← Retour aux résultats</a>

        <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="font-display text-2xl font-bold text-tauf-green">{{ $result->score }} / {{ $result->total }}</h2>
                    <p class="mt-1 text-sm text-tauf-gray">{{ $result->created_at->format('d/m/Y à H:i') }} · {{ $result->percentage() }} %</p>
                </div>
                <a href="mailto:{{ $result->email }}" class="btn-primary !py-2.5 text-xs">Contacter par e-mail</a>
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-tauf-gray">Nom</dt><dd class="font-semibold text-tauf-ink">{{ $result->name }}</dd></div>
                <div><dt class="text-tauf-gray">E-mail</dt><dd class="font-semibold text-tauf-ink">{{ $result->email }}</dd></div>
                @if ($result->ip_address)<div><dt class="text-tauf-gray">Adresse IP</dt><dd class="text-tauf-ink">{{ $result->ip_address }}</dd></div>@endif
            </dl>

            <div class="mt-6 space-y-3">
                @foreach ($result->answers as $index => $answer)
                    <div class="rounded-2xl bg-gray-50 p-4 text-sm">
                        <p class="flex items-start gap-2 font-semibold text-tauf-ink">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold text-white {{ $answer['correct'] ? 'bg-tauf-green' : 'bg-tauf-red' }}">{{ $answer['correct'] ? '✓' : '✕' }}</span>
                            {{ $index + 1 }}. {{ $answer['question'] }}
                        </p>
                        <p class="mt-2 pl-7 text-tauf-gray">Réponse : {{ $answer['chosen'] ?: '—' }}</p>
                        @unless ($answer['correct'])
                            <p class="mt-1 pl-7 font-medium text-tauf-green">Bonne réponse : {{ $answer['correct_answer'] }}</p>
                        @endunless
                    </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('admin.quiz-results.destroy', $result) }}" method="POST" data-confirm="Supprimer ce résultat ?" class="mt-4">
            @csrf @method('DELETE')
            <button class="rounded-lg bg-red-50 px-4 py-2.5 text-xs font-semibold text-red-600">Supprimer ce résultat</button>
        </form>
    </div>
@endsection
