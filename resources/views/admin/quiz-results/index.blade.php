@extends('layouts.admin')

@section('title', 'Résultats du test')
@section('heading', 'Résultats du test de connaissances')
@section('subheading', 'Consultez les scores et les réponses envoyées via le quiz du site')

@section('content')
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="divide-y divide-gray-100">
            @forelse ($results as $result)
                <div class="flex flex-wrap items-center gap-4 p-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-tauf-green-light text-sm font-bold text-tauf-green">
                        {{ $result->percentage() }}%
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-tauf-ink">{{ $result->name }}</p>
                        <p class="text-xs text-tauf-gray">{{ $result->email }}</p>
                    </div>
                    <p class="text-sm font-semibold text-tauf-green">{{ $result->score }} / {{ $result->total }}</p>
                    <span class="hidden text-xs text-tauf-gray sm:block">{{ $result->created_at->format('d/m/Y H:i') }}</span>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('admin.quiz-results.show', $result) }}" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Lire</a>
                        <form action="{{ route('admin.quiz-results.destroy', $result) }}" method="POST" data-confirm="Supprimer ce résultat ?">
                            @csrf @method('DELETE')
                            <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-10 text-center text-tauf-gray">Aucun résultat pour le moment.</p>
            @endforelse
        </div>
        @if ($results->hasPages())<div class="border-t border-gray-100 p-4">{{ $results->links() }}</div>@endif
    </div>
@endsection
