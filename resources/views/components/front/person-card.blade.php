@props(['member', 'compact' => false, 'featured' => false])

<div @class([
    'card overflow-hidden text-center',
    'ring-2 ring-tauf-gold' => $featured,
])>
    <div class="aspect-square overflow-hidden bg-tauf-green-light">
        <img src="{{ upload_url($member->photo, 'images/placeholder.svg') }}"
             alt="Photo de {{ $member->name }}"
             loading="lazy"
             class="h-full w-full object-cover">
    </div>
    <div class="{{ $compact ? 'p-4' : 'p-5' }}">
        <h3 class="font-display font-bold text-tauf-ink">{{ $member->name }}</h3>
        @if ($member->role)
            <p class="mt-1 text-sm font-medium text-tauf-green">{{ $member->role }}</p>
        @endif
        @if (! $compact && $member->bio)
            <p class="mt-3 line-clamp-3 text-xs text-tauf-gray">{{ $member->bio }}</p>
        @endif
    </div>
</div>
