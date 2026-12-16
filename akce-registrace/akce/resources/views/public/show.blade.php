@extends('layouts.app')
@section('title', $event->title)

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>{{ $event->location }}, {{ $event->starts_at->format('j. n. Y H:i') }}</p>
    <p>Volná místa: {{ $event->remaining() }} z {{ $event->capacity }}</p>

    @if ($event->remaining() > 0)
        <form method="post" action="{{ route('public.register', $event) }}" class="stack">
            @csrf
            <label>Jméno <input name="name" value="{{ old('name') }}" required maxlength="255"></label>
            <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required></label>
            <button>Registrovat se</button>
        </form>
    @else
        <p class="full">Registrace je uzavřena, kapacita je naplněna.</p>
    @endif
@endsection
