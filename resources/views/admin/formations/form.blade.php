@extends('layouts.admin')

@section('title', $formation->exists ? 'Modifier la formation' : 'Nouvelle formation')
@section('heading', $formation->exists ? 'Modifier la formation' : 'Nouvelle formation')

@section('content')
    <form action="{{ $formation->exists ? route('admin.formations.update', $formation) : route('admin.formations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($formation->exists) @method('PUT') @endif
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-5">
                    <x-admin.input name="title" label="Titre de la formation" :value="$formation->title" required placeholder="ex. Financement de micros-projets" />
                    <x-admin.input name="slug" label="Slug" :value="$formation->slug" help="Laissez vide pour générer automatiquement." />
                    <x-admin.input name="subtitle" label="Sous-titre" :value="$formation->subtitle" />
                    <x-admin.textarea name="excerpt" label="Résumé" :value="$formation->excerpt" :rows="3" />
                    <x-admin.editor name="body" label="Description détaillée" :value="$formation->body" />
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-5">
                    <h3 class="font-display font-bold text-tauf-ink">SEO</h3>
                    <x-admin.input name="meta_title" label="Titre SEO" :value="$formation->meta_title" />
                    <x-admin.textarea name="meta_description" label="Description SEO" :value="$formation->meta_description" :rows="3" />
                </div>
            </div>
            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-5">
                    <h3 class="font-display font-bold text-tauf-ink">Paramètres</h3>
                    <x-admin.select name="status" label="Statut" :value="$formation->status" :options="['publie' => 'Publié', 'brouillon' => 'Brouillon']" required />
                    <x-admin.input name="order" label="Ordre d'affichage" type="number" :value="$formation->order ?? 0" />
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <x-admin.image name="cover" label="Image de couverture" :value="$formation->cover" />
                </div>
                <div class="flex flex-col gap-3">
                    <button class="btn-primary w-full">Enregistrer</button>
                    <a href="{{ route('admin.formations.index') }}" class="btn-outline-dark w-full">Annuler</a>
                </div>
            </div>
        </div>
    </form>
@endsection
