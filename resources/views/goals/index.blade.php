@extends('layouts.app')

@section('title', 'Goals · WEBSEA')

@section('content')
<h1 class="page">Goals</h1>
<p class="sub">The bigger picture.</p>

<a href="{{ route('goals.create') }}" class="btn" style="margin-bottom: 20px; display: inline-block;">+ New Goal</a>

@if($goals->isEmpty())
    <p class="empty">No goals yet. Create one to track your progress.</p>
@else
    @foreach($goals as $goal)
        <a href="{{ route('goals.show', $goal) }}" class="card" style="display: block; text-decoration: none; margin-bottom: 16px;">
            <div class="meta">Goal</div>
            <h3>{{ $goal->title }}</h3>
            <p>{{ $goal->description }}</p>

            @php
                $total = $goal->tasks->count();
                $completed = $goal->tasks->where('status', 'completed')->count();
            @endphp
            <p style="margin-top: 10px; font-weight: 600; color: var(--deep);">
                Progress: {{ $completed }} / {{ $total }} tasks
            </p>
        </a>
    @endforeach
@endif
@endsection
