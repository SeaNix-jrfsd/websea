@extends('layouts.app')
@section('title', 'WEBSEA')
@section('content')
<div class="thought">
  <div class="eyebrow">Today</div>
  @if($quote)
    <div class="q">{{ $quote->body }}</div>
    <div class="by"><b>—</b>{{ $attribution }}</div>
  @else
    <div class="q">Feed your mind. Find your direction.</div>
  @endif
  <div class="line"></div>
</div>

<div class="sec"><h2>Latest from the Magazine</h2><a href="{{ route('magazine') }}">See all</a></div>
@forelse($latest as $a)
  <a class="card {{ $loop->first ? 'feat' : '' }}" href="{{ route('magazine.show', $a->slug) }}">
    <div class="meta">{{ $a->topic }} · {{ $a->format }} · {{ $a->read_minutes }} min</div>
    <h3>{{ $a->title }}</h3>
    <p>{{ $a->excerpt }}</p>
  </a>
@empty
  <p class="empty">Stories are on their way.</p>
@endforelse
@endsection
