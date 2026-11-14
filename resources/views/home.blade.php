@extends('layouts.app')

@section('title', 'WEBSEA')

@push('head')
<style>
.home-page{padding-bottom:12px}
.home-page .thought{position:relative;margin:28px 0 34px;padding:27px 26px 26px;overflow:hidden;border:1px solid rgba(245,158,11,.22);border-radius:24px;background:linear-gradient(145deg,#fff 8%,#fffdf7 100%);box-shadow:0 14px 36px rgba(30,58,138,.06)}
.home-page .thought:after{position:absolute;right:-42px;bottom:-74px;width:180px;height:180px;border:1px solid rgba(245,158,11,.17);border-radius:50%;content:""}
.home-page .thought-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px}
.home-page .thought-heading .eyebrow{margin:0}
.home-page .bookmark-form{flex:none}
.home-page .bookmark-button{display:grid;width:40px;height:40px;place-items:center;border:1px solid rgba(30,58,138,.12);border-radius:12px;background:#fff;color:var(--deep);cursor:pointer;transition:background .16s ease,color .16s ease,transform .16s ease}
.home-page .bookmark-button:hover{transform:translateY(-1px);background:#fff8e8;color:#a87916}
.home-page .bookmark-button svg{width:19px;height:19px}
.home-page .quote{position:relative;z-index:1;max-width:520px;font-family:Georgia,"Times New Roman",serif;font-size:clamp(25px,6vw,36px);line-height:1.32;letter-spacing:-.025em;color:var(--deep)}
.home-page .by{position:relative;z-index:1;margin-top:18px;font-size:13px;color:var(--mute)}
.home-page .by b{margin-right:7px;color:var(--gold);font-weight:600}
.home-page .line{position:relative;z-index:1;width:52px;margin-top:22px}
.home-page .section-heading{display:flex;align-items:end;justify-content:space-between;gap:12px;margin:0 0 15px}
.home-page .section-heading .eyebrow{margin:0 0 5px}
.home-page .section-heading h2{color:var(--deep);font-size:21px;font-weight:600;letter-spacing:-.035em}
.home-page .section-heading a{flex:none;padding-bottom:3px;color:var(--blue);font-size:13px;font-weight:600}
.home-page .section-heading a:hover{text-decoration:underline;text-underline-offset:3px}
.home-page .story-list{display:grid;gap:12px}
.home-page .story{position:relative;display:block;padding:19px 20px 20px;overflow:hidden;border:1px solid var(--mist);border-radius:18px;background:#fff;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.home-page .story:hover{transform:translateY(-2px);border-color:rgba(37,99,235,.25);box-shadow:0 12px 28px rgba(30,58,138,.08)}
.home-page .story.featured{padding:25px 24px;border-color:var(--deep);background:linear-gradient(135deg,#1E3A8A,#193273);box-shadow:0 14px 30px rgba(30,58,138,.15)}
.home-page .story .meta{margin-bottom:9px;color:#a87916;font-size:10px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
.home-page .story.featured .meta{color:#f8cf78}
.home-page .story h3{max-width:520px;color:var(--deep);font-family:Georgia,"Times New Roman",serif;font-size:21px;font-weight:600;line-height:1.32;letter-spacing:-.02em}
.home-page .story.featured h3{color:#fff;font-size:26px}
.home-page .story p{max-width:520px;margin-top:9px;color:var(--mute);font-size:14px;line-height:1.65}
.home-page .story.featured p{color:#d6def0}
.home-page .empty{padding:25px;border:1px dashed #cbd5e1;border-radius:18px;background:rgba(255,255,255,.7);text-align:center}
@media(max-width:420px){.home-page .thought{margin:21px 0 29px;padding:22px 20px}.home-page .story{padding:17px}.home-page .story.featured{padding:21px 19px}}
</style>
@endpush

@section('content')
<main class="home-page">
    <section class="thought" aria-label="Thought for today">
        <div class="thought-heading">
            <p class="eyebrow">A moment for today</p>
            @if($quote)
                <form class="bookmark-form" method="POST" action="{{ route($quoteSaved ? 'quotes.destroy' : 'quotes.save', $quote) }}">
                    @csrf
                    @if($quoteSaved)
                        @method('DELETE')
                    @endif
                    <button class="bookmark-button" type="submit" aria-label="{{ $quoteSaved ? 'Remove saved quote' : 'Save quote' }}" title="{{ $quoteSaved ? 'Remove saved quote' : 'Save quote' }}">
                        <svg viewBox="0 0 24 24" fill="{{ $quoteSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 4.75A1.75 1.75 0 0 1 7.75 3h8.5A1.75 1.75 0 0 1 18 4.75V21l-6-4-6 4V4.75Z"></path>
                        </svg>
                    </button>
                </form>
            @endif
        </div>
        @if($quote)
            <blockquote class="quote">{{ $quote->body }}</blockquote>
            <p class="by"><b>—</b>{{ $attribution }}</p>
        @else
            <blockquote class="quote">Feed your mind. Find your direction.</blockquote>
        @endif
        <div class="line" aria-hidden="true"></div>
    </section>

    <section aria-labelledby="latest-heading">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Ideas worth your time</p>
                <h2 id="latest-heading">From the magazine</h2>
            </div>
            <a href="{{ route('magazine') }}">Explore all <span aria-hidden="true">→</span></a>
        </div>

        <div class="story-list">
            @forelse($latest as $article)
                <a class="story {{ $loop->first ? 'featured' : '' }}" href="{{ route('magazine.show', $article->slug) }}">
                    <p class="meta">{{ $article->topic }} <span aria-hidden="true">·</span> {{ $article->format }} <span aria-hidden="true">·</span> {{ $article->read_minutes }} min read</p>
                    <h3>{{ $article->title }}</h3>
                    <p>{{ $article->excerpt }}</p>
                </a>
            @empty
                <p class="empty">Fresh stories are on their way. Check back soon.</p>
            @endforelse
        </div>
    </section>
</main>
@endsection
