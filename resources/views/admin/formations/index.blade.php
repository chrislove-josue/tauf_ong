@extends('layouts.admin')

@section('title', 'Formations')
@section('heading', 'Formations')
@section('subheading', 'Gérez les formations proposées par l’ONG TAUF')

@section('content')
    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 p-4">
            <p class="text-sm text-tauf-gray">{{ $formations->total() }} formation(s)</p>
            <a href="{{ route('admin.formations.create') }}" class="btn-primary !py-2.5 text-xs">+ Nouvelle formation</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-tauf-gray">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Formation</th>
                        <th class="px-4 py-3 font-semibold">Statut</th>
                        <th class="px-4 py-3 font-semibold">Ordre</th>
                        <th class="px-4 py-3 font-semibold">Vues</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($formations as $formation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ upload_url($formation->cover) }}" alt="" class="h-10 w-14 rounded-lg object-cover">
                                    <div>
                                        <p class="font-semibold text-tauf-ink">{{ $formation->title }}</p>
                                        <p class="text-xs text-tauf-gray">{{ $formation->subtitle }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $formation->status === 'publie' ? 'bg-tauf-green-light text-tauf-green' : 'bg-gray-100 text-gray-500' }}">{{ ucfirst($formation->status) }}</span></td>
                            <td class="px-4 py-3 text-tauf-gray">{{ $formation->order }}</td>
                            <td class="px-4 py-3 text-tauf-gray">{{ number_format($formation->views, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('formations.show', $formation) }}" target="_blank" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold hover:border-tauf-green hover:text-tauf-green">Voir</a>
                                    <a href="{{ route('admin.formations.edit', $formation) }}" class="rounded-lg bg-tauf-green-light px-3 py-1.5 text-xs font-semibold text-tauf-green">Modifier</a>
                                    <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" data-confirm="Supprimer cette formation ?">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600">Suppr.</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-tauf-gray">Aucune formation.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($formations->hasPages())<div class="border-t border-gray-100 p-4">{{ $formations->links() }}</div>@endif
    </div>
@endsection
