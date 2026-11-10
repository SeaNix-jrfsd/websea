@extends('layouts.app')

@section('title', 'Tasks · WEBSEA')

@section('content')
<h1 class="page">Tasks</h1>
<p class="sub">Keep track of what needs to be done.</p>

<a href="{{ route('tasks.create') }}" class="btn" style="margin-bottom: 20px; display: inline-block;">+ New Task</a>

<!-- Calendar Heatmap -->
<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-bottom: 12px;">{{ now()->format('F Y') }}</h3>
    <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px;">
        @foreach($calendar as $day => $status)
            @php
                $bgColor = match($status) {
                    'green' => '#DCFCE7', // Light green
                    'orange' => '#FED7AA', // Light orange
                    'red' => '#FECACA',    // Light red
                    default => '#F1F5F9'
                };
                $textColor = match($status) {
                    'green' => '#166534',
                    'orange' => '#9A3412',
                    'red' => '#991B1B',
                    default => '#64748B'
                };
            @endphp
            <div style="
                background: {{ $bgColor }};
                color: {{ $textColor }};
                text-align: center;
                padding: 8px 0;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
            ">
                {{ $day }}
            </div>
        @endforeach
    </div>
</div>

<!-- Task List -->
@if($tasks->isEmpty())
    <p class="empty">No tasks yet. Check back soon.</p>
@else
    <div class="chips">
        @foreach($tasks as $task)
            <div class="card" style="width: 100%;">
                <div class="meta">{{ $task->goal ? $task->goal->title : 'Standalone' }}</div>
                <h3>{{ $task->title }}</h3>
                <p>Due: {{ $task->due_at ? $task->due_at->format('M d, Y H:i') : 'No deadline' }}</p>
                <p style="color: {{ $task->status === 'completed' ? 'green' : 'red' }};">Status: {{ ucfirst($task->status) }}</p>
            </div>
        @endforeach
    </div>
@endif
@endsection
