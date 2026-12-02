@props([
    'name',
    'label' => null,
    'value' => null,
    'help' => null,
    'preview' => true,
])

@php
    $uid = 'image-'.str_replace('-', '', \Illuminate\Support\Str::uuid()->toString());
    $current = old($name);
    $current = is_string($current) && $current !== ''
        ? $current
        : (is_string($value) && $value !== '' ? $value : null);
    $mediaUrl = \Illuminate\Support\Facades\Route::has('admin.media.library')
        ? route('admin.media.library')
        : null;
@endphp

<div data-image-field>
    @if ($label)
        <label for="{{ $uid }}-file" class="mb-1.5 block text-sm font-semibold text-tauf-ink">{{ $label }}</label>
    @endif

    <input type="hidden" name="{{ $name }}" id="{{ $uid }}-value" value="{{ $current }}">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        @if ($preview)
            <a href="{{ upload_url($current) }}" target="_blank" rel="noopener" class="group relative block shrink-0 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                <img
                    id="{{ $uid }}-preview"
                    data-image-preview
                    src="{{ upload_url($current) }}"
                    alt="Aperçu de l’image"
                    class="h-32 w-full object-cover sm:h-28 sm:w-44">
                <span class="absolute inset-x-0 bottom-0 bg-black/55 py-1 text-center text-[10px] font-semibold uppercase tracking-wide text-white opacity-0 transition group-hover:opacity-100">Agrandir</span>
            </a>
        @endif

        <div class="min-w-0 flex-1 space-y-2">
            <input
                type="file"
                name="{{ $name }}"
                id="{{ $uid }}-file"
                accept="image/*"
                data-image-input="#{{ $uid }}-preview"
                data-image-value="#{{ $uid }}-value"
                {{ $attributes->merge(['class' => 'w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-tauf-green-light file:px-4 file:py-1.5 file:text-tauf-green']) }}>

            @if ($mediaUrl)
                <button
                    type="button"
                    data-media-picker
                    data-media-target="#{{ $uid }}-value"
                    data-media-preview="#{{ $uid }}-preview"
                    data-media-library="{{ $mediaUrl }}"
                    class="inline-flex items-center gap-2 rounded-full border border-tauf-green/30 bg-tauf-green-light px-4 py-1.5 text-xs font-semibold text-tauf-green transition hover:bg-tauf-green hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 5h16v14H4zM4 15l5-5 4 4 3-3 4 4"/><circle cx="9" cy="8.5" r="1.3"/></svg>
                    Choisir dans la médiathèque
                </button>
            @endif

            <p class="text-[11px] text-tauf-gray">Téléversez un fichier ou choisissez une image déjà présente dans la médiathèque.</p>
            @if ($help)<p class="text-xs text-tauf-gray">{{ $help }}</p>@endif
            @error($name)<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
</div>
