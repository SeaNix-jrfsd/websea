@extends('layouts.app')

@section('title', $goal->title . ' · WEBSEA')

@section('content')
<a href="{{ route('goals.index') }}" style="font-size: 14px; color: var(--blue); display: inline-block; margin-top: 20px;">&larr; Back to Goals</a>

<h1 class="page">{{ $goal->title }}</h1>
<p class="sub">{{ $goal->description }}</p>

@php
    $total = $goal->tasks->count();
    $completed = $goal->tasks->where('status', 'completed')->count();
    $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
@endphp

<!-- Progress Bar -->
<div style="margin-bottom: 24px; background: var(--mist); border-radius: 8px; height: 12px; overflow: hidden;">
    <div style="width: {{ $percentage }}%; height: 100%; background: var(--gold); transition: width 0.3s;"></div>
</div>
<p style="font-size: 13px; color: var(--mute); margin-bottom: 24px;">{{ $percentage }}% complete ({{ $completed }} of {{ $total }} tasks)</p>

<h3 style="margin-bottom: 12px;">Tasks</h3>
@if($goal->tasks->isEmpty())
    <p class="empty">No tasks assigned to this goal yet.</p>
@else
    @foreach($goal->tasks as $task)
        <div class="card" style="width: 100%; margin-bottom: 8px;">
            <h3>{{ $task->title }}</h3>
            <p>Due: {{ $task->due_at ? $task->due_at->format('M d, Y') : 'No deadline' }}</p>
            <p style="color: {{ $task->status === 'completed' ? 'green' : 'red' }};">Status: {{ ucfirst($task->status) }}</p>
        </div>
    @endforeach
@endif
@endsection
