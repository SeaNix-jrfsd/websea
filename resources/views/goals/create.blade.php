@extends('layouts.app')

@section('title', 'New Goal · WEBSEA')

@section('content')
<a href="{{ route('goals.index') }}" style="font-size: 14px; color: var(--blue); display: inline-block; margin-top: 20px;">&larr; Back to Goals</a>

<h1 class="page">New Goal</h1>

<form method="POST" action="{{ route('goals.store') }}">
    @csrf

    <div style="margin-bottom: 16px;">
        <label class="sub" for="title">What is the goal?</label>
        <input class="field" id="title" name="title" type="text" required autofocus style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
        @error('title')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label class="sub" for="description">Why does this matter? (Optional)</label>
        <textarea class="field" id="description" name="description" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;"></textarea>
        @error('description')<p class="err">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 24px;">
        <label class="sub" for="target_date">Target Date (Optional)</label>
        <input class="field" id="target_date" name="target_date" type="date" style="width: 100%; padding: 12px; border: 1px solid var(--mist); border-radius: 8px;">
        @error('target_date')<p class="err">{{ $message }}</p>@enderror
    </div>

    <button class="btn" type="submit" style="width: 100%;">Save Goal</button>
</form>
@endsection
