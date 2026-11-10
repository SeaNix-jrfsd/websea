@extends('layouts.app')

@section('title', 'New Task · WEBSEA')

@section('content')
<a href="{{ route('tasks.index') }}" style="font-size: 14px; color: var(--blue); display: inline-block; margin-top: 20px;">&larr; Back to Tasks</a>

<h1 class="page">New Task</h1>

<form method="POST" action="{{ route('tasks.store') }}">
    @csrf

    <div style="margin-bottom: 16px;">
        <label class="sub" for="title">What needs to be done?</label>
        <input class="field" id="title" name="title" type="text" required autofocus style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
        @error('title')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label class="sub" for="goal_id">Part of a Goal? (Optional)</label>
        <select class="field" id="goal_id" name="goal_id" style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
            <option value="">None</option>
            @foreach($goals as $goal)
                <option value="{{ $goal->id }}">{{ $goal->title }}</option>
            @endforeach
        </select>
    </div>

    <div style="margin-bottom: 16px;">
        <label class="sub" for="recurrence">Repeat</label>
        <select class="field" id="recurrence" name="recurrence" style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
            <option value="">One-time only</option>
            <option value="daily">Every Day</option>
        </select>
    </div>

    <div style="margin-bottom: 16px;">
        <label class="sub" for="due_at">Deadline</label>
        <input class="field" id="due_at" name="due_at" type="datetime-local" required style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
        @error('due_at')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 24px;">
        <label class="sub" for="reminder_at">Remind me at (Optional)</label>
        <input class="field" id="reminder_at" name="reminder_at" type="datetime-local" style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
        @error('reminder_at')<p class="err">{{ $message }}</p>@enderror
    </div>

    <button class="btn" type="submit" style="width: 100%;">Save Task</button>
</form>
@endsection
