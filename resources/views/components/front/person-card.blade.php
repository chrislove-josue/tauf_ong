@props(['member', 'featured' => false])

<div @class([
    'card mx-auto w-full max-w-[240px] overflow-hidden text-center',
    'ring-2 ring-tauf-gold' => $featured,
])>
    <div class="aspect-square overflow-hidden bg-tauf-green-light">
        <img src="{{ upload_url($member->photo, 'images/placeholder.svg') }}"
             alt="Photo de {{ $member->name }}"
             loading="lazy"
             class="h-full w-full object-cover">
    </div>
    <div class="flex h-28 flex-col justify-center overflow-hidden p-4">
        <h3 class="line-clamp-2 font-display font-bold text-tauf-ink">{{ $member->name }}</h3>
        @if ($member->role)
            <p class="mt-1 line-clamp-2 text-sm font-medium text-tauf-green">{{ $member->role }}</p>
        @endif
    </div>
</div>
