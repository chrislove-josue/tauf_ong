@extends('layouts.front')

@section('title', $formation->title)
@section('meta_description', $formation->meta_description ?: $formation->excerpt ?: $formation->title)

@section('content')
    <x-front.banner
        :title="$formation->title"
        :subtitle="$formation->subtitle"
        :image="$formation->cover"
        :crumbs="['Formations' => route('formations.index'), $formation->title => null]" />

    <section class="container-tauf py-16">
        <div class="mb-6 text-sm text-tauf-gray">
            <x-front.views :count="$formation->views" />
        </div>
        <div class="grid gap-12 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($formation->cover)
                    <img src="{{ upload_url($formation->cover) }}" alt="{{ $formation->title }}" class="mb-8 w-full rounded-3xl object-cover">
                @endif
                <div class="prose-tauf">{!! $formation->body ?: '<p>'.e($formation->excerpt).'</p>' !!}</div>

                <div class="mt-8">
                    <x-front.share :title="$formation->title" />
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl bg-tauf-green p-6 text-white">
                    <h3 class="font-display text-lg font-bold">S’inscrire</h3>
                    <p class="mt-2 text-sm text-white/85">Intéressé(e) par cette formation ? Inscrivez-vous en quelques instants.</p>
                    <a href="{{ route('formations.registration.show', $formation) }}" class="btn-gold mt-4 w-full !py-2.5 text-xs">S’inscrire à cette formation</a>
                </div>
                @if ($others->isNotEmpty())
                    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                        <h3 class="font-display text-lg font-bold text-tauf-ink">Autres formations</h3>
                        <ul class="mt-4 space-y-3">
                            @foreach ($others as $other)
                                <li>
                                    <a href="{{ route('formations.show', $other) }}" class="flex items-center gap-3 text-sm text-tauf-gray hover:text-tauf-green">
                                        <img src="{{ upload_url($other->cover) }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                                        <span class="font-medium">{{ $other->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
