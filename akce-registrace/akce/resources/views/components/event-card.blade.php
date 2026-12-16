{{-- Karta akce ve tvaru vstupenky: vlevo datum, vpravo údaje --}}
@props(['event'])

<article class="ticket">
    <time datetime="{{ $event->starts_at->toIso8601String() }}">
        <strong>{{ $event->starts_at->format('j.') }}</strong>
        {{ $event->starts_at->format('n. Y') }}
    </time>
    <div>
        <h2><a href="{{ route('public.show', $event) }}">{{ $event->title }}</a></h2>
        <p>{{ $event->location }}, {{ $event->starts_at->format('H:i') }}</p>
        @if ($event->remaining() > 0)
            <p>Volná místa: {{ $event->remaining() }} z {{ $event->capacity }}</p>
        @else
            <p class="full">Obsazeno</p>
        @endif
    </div>
</article>
