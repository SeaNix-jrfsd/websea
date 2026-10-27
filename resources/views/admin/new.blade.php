@extends('layouts.app')
@section('title', 'New article · WEBSEA')
@push('head')
<style>
.field{display:block;width:100%;font:inherit;font-size:16px;padding:12px 14px;border:1px solid var(--mist);border-radius:12px;background:#fff;margin:6px 0 14px}
textarea.field{min-height:220px;line-height:1.5}
.row{display:flex;gap:12px}.row>div{flex:1}
label.l{font-size:13px;color:var(--mute)}
.err{color:#B91C1C;font-size:13px;margin:-8px 0 12px}
.ok{background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;border-radius:12px;padding:12px 14px;font-size:14px;margin-bottom:16px}
.btn.alt{background:#fff;color:var(--deep);border:1px solid var(--deep)}
.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:6px}
</style>
@endpush
@section('content')
<h1 class="page">New article</h1>
@if(session('status'))<div class="ok">{{ session('status') }}</div>@endif

<form method="POST" action="{{ route('admin.store') }}">
  @csrf
  <label class="l" for="title">Title</label>
  <input class="field" id="title" name="title" value="{{ old('title') }}" required>
  @error('title')<p class="err">{{ $message }}</p>@enderror

  <div class="row">
    <div>
      <label class="l" for="topic">Topic</label>
      <select class="field" id="topic" name="topic">
        @foreach($topics as $t)<option {{ old('topic') === $t ? 'selected' : '' }}>{{ $t }}</option>@endforeach
      </select>
    </div>
    <div>
      <label class="l" for="format">Format</label>
      <select class="field" id="format" name="format">
        @foreach($formats as $f)<option {{ old('format') === $f ? 'selected' : '' }}>{{ $f }}</option>@endforeach
      </select>
    </div>
  </div>

  <label class="l" for="excerpt">Short description (max 300 characters)</label>
  <input class="field" id="excerpt" name="excerpt" maxlength="300" value="{{ old('excerpt') }}" required>
  @error('excerpt')<p class="err">{{ $message }}</p>@enderror

  <label class="l" for="body">Article (leave a blank line between paragraphs)</label>
  <textarea class="field" id="body" name="body" required>{{ old('body') }}</textarea>
  @error('body')<p class="err">{{ $message }}</p>@enderror

  <label class="l"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}> Feature at the top of the Magazine</label>

  <div class="actions">
    <button class="btn alt" type="submit" name="action" value="publish">Publish</button>
    <button class="btn" type="submit" name="action" value="publish_push" onclick="return confirm('Publish and send a notification to every subscribed device?')">Publish &amp; Push</button>
  </div>
</form>

<form method="POST" action="{{ route('admin.logout') }}" style="margin-top:24px">
  @csrf
  <button class="btn alt" type="submit">Sign out</button>
</form>
@endsection
