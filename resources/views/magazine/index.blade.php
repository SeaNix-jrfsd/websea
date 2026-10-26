@extends('layouts.app')
@section('title', 'Magazine · WEBSEA')
@section('content')
<h1 class="page">Magazine</h1>
<p class="sub">A headline tells you what happened. We help you understand it.</p>

<div class="chips">
  <a class="chip {{ $topic ? '' : 'on' }}" href="{{ route('magazine') }}">All</a>
  @foreach($topics as $t)
    <a class="chip {{ $topic === $t ? 'on' : '' }}" href="{{ route('magazine', ['topic' => $t]) }}">{{ $t }}</a>
  @endforeach
</div>

@forelse($articles as $a)
  <a class="card {{ $loop->first ? 'feat' : '' }}" href="{{ route('magazine.show', $a->slug) }}">
    <div class="meta">{{ $a->topic }} · {{ $a->format }} · {{ $a->read_minutes }} min</div>
    <h3>{{ $a->title }}</h3>
    <p>{{ $a->excerpt }}</p>
  </a>
@empty
  <p class="empty">Nothing here yet.</p>
@endforelse
@endsection
