@extends('layouts.app')
@section('title', $article->title . ' · WEBSEA')
@push('head')
<style>
.back{display:inline-block;margin:20px 0 4px;font-size:14px;color:var(--blue);min-height:44px;line-height:44px}
.art h1{font-size:30px;line-height:1.2;letter-spacing:-.015em;color:var(--deep);margin:6px 0 10px}
.art .lead{font-size:18px;line-height:1.5;color:var(--mute);margin-bottom:22px}
.art .body p{font-size:17px;line-height:1.7;margin-bottom:18px}
</style>
@endpush
@section('content')
<a class="back" href="{{ route('magazine') }}">← Magazine</a>
<article class="art">
  <div class="eyebrow">{{ $article->topic }} · {{ $article->format }} · {{ $article->read_minutes }} min read</div>
  <h1>{{ $article->title }}</h1>
  <p class="lead">{{ $article->excerpt }}</p>
  <div class="body">
    @foreach(preg_split('/\R{2,}/', trim($article->body)) as $para)
      <p>{!! nl2br(e($para)) !!}</p>
    @endforeach
  </div>
</article>

@if($more->isNotEmpty())
  <div class="sec" style="margin-top:30px"><h2>Keep reading</h2></div>
  @foreach($more as $a)
    <a class="card" href="{{ route('magazine.show', $a->slug) }}">
      <div class="meta">{{ $a->topic }} · {{ $a->read_minutes }} min</div>
      <h3>{{ $a->title }}</h3>
    </a>
  @endforeach
@endif
@endsection
