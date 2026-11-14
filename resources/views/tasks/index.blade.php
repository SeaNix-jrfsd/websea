@extends('layouts.app')

@section('title', 'Tasks · WEBSEA')

@push('head')
<style>
.tasks-page{padding:9px 0 18px}
.tasks-page .intro{margin:18px 0 22px}
.tasks-page .eyebrow{margin-bottom:8px}
.tasks-page h1.page{margin:0;color:var(--deep);font-size:clamp(29px,7vw,36px);font-weight:600;letter-spacing:-.045em}
.tasks-page .title-row{display:flex;align-items:center;flex-wrap:wrap;gap:12px}
.tasks-page .streak{padding:6px 10px;border:1px solid #f3dfb2;border-radius:999px;background:#fff8e8;color:#94620f;font-size:12px;font-weight:600;white-space:nowrap}
.tasks-page .sub{margin:7px 0 0;font-size:15px}
.tasks-page .actions{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:23px}
.tasks-page .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:12px;font-size:14px;font-weight:600;transition:transform .16s ease,box-shadow .16s ease}
.tasks-page .btn:hover{transform:translateY(-1px);box-shadow:0 7px 16px rgba(30,58,138,.14)}
.tasks-page .btn-primary{background:var(--deep)}
.tasks-page .btn-secondary{border:1px solid #d6deed;background:#fff;color:var(--deep)}
.tasks-page .notice{margin:0 0 16px;padding:13px 15px;border:1px solid #b8dfc7;border-radius:13px;background:#f0fbf4;color:#21643b;font-size:14px}
.tasks-page .panel{margin-bottom:24px;padding:19px;border:1px solid var(--mist);border-radius:20px;background:#fff;box-shadow:0 10px 28px rgba(30,58,138,.045)}
.tasks-page .panel-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:17px}
.tasks-page .panel-heading h2{color:var(--deep);font-family:Georgia,"Times New Roman",serif;font-size:21px;font-weight:600;letter-spacing:-.025em}
.tasks-page .panel-heading p{margin-top:4px;color:var(--mute);font-size:12px}
.tasks-page .calendar-legend{display:flex;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid #edf0f5}
.tasks-page .legend-item{display:flex;align-items:center;gap:6px;color:var(--mute);font-size:11px}
.tasks-page .legend-dot{width:8px;height:8px;border-radius:50%}
.tasks-page .calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:7px}
.tasks-page .weekday{padding:2px 0 5px;color:#94a3b8;text-align:center;font-size:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
.tasks-page .calendar-day{display:grid;min-height:36px;place-items:center;border:1px solid transparent;border-radius:10px;font-size:12px;font-weight:600}
.tasks-page .calendar-day.free{background:#f5f7fb;color:#65748b}
.tasks-page .calendar-day.due{border-color:#f5e1b5;background:#fff8e8;color:#92600b}
.tasks-page .calendar-day.overdue{border-color:#f2d0cb;background:#fff1ef;color:#a33f35}
.tasks-page .calendar-day.today{outline:2px solid var(--deep);outline-offset:1px}
.tasks-page .task-heading{display:flex;align-items:baseline;justify-content:space-between;gap:10px;margin:0 0 12px}
.tasks-page .task-heading h2{color:var(--deep);font-size:20px;font-weight:600;letter-spacing:-.03em}
.tasks-page .task-count{color:var(--mute);font-size:12px}
.tasks-page .task-list{display:grid;gap:11px}
.tasks-page .task-card{padding:17px;border:1px solid var(--mist);border-radius:17px;background:#fff;transition:border-color .16s ease,box-shadow .16s ease}
.tasks-page .task-card:hover{border-color:#cbd6e8;box-shadow:0 8px 20px rgba(30,58,138,.05)}
.tasks-page .task-topline{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:9px}
.tasks-page .task-goal{overflow:hidden;color:#92701d;font-size:10px;font-weight:700;letter-spacing:.1em;text-overflow:ellipsis;text-transform:uppercase;white-space:nowrap}
.tasks-page .status{flex:none;padding:5px 9px;border-radius:999px;font-size:10px;font-weight:700;letter-spacing:.035em;text-transform:uppercase}
.tasks-page .status.pending{background:#fff5da;color:#86600d}
.tasks-page .status.completed{background:#eaf7ee;color:#2d7042}
.tasks-page .task-card h3{color:var(--deep);font-family:Georgia,"Times New Roman",serif;font-size:19px;font-weight:600;line-height:1.35;letter-spacing:-.02em}
.tasks-page .task-due{margin-top:7px;color:var(--mute);font-size:13px}
.tasks-page .task-repeat{display:inline-block;margin-top:9px;padding:4px 8px;border-radius:7px;background:#f2f5fa;color:#64748b;font-size:11px}
.tasks-page .task-footer{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:14px;padding-top:13px;border-top:1px solid #edf0f5}
.tasks-page .task-footer .task-due{margin:0}
.tasks-page .complete-btn{min-height:38px;padding:9px 13px;border:0;border-radius:10px;background:var(--gold);color:#fff;font:inherit;font-size:12px;font-weight:700;cursor:pointer;transition:background .16s ease}
.tasks-page .complete-btn:hover{background:#d88906}
.tasks-page .empty-state{padding:25px;border:1px dashed #cbd5e1;border-radius:17px;background:rgba(255,255,255,.7);text-align:center}
.tasks-page .empty-state h3{color:var(--deep);font-family:Georgia,"Times New Roman",serif;font-size:19px}
.tasks-page .empty-state p{margin-top:6px;color:var(--mute);font-size:13px;line-height:1.55}
@media(max-width:420px){.tasks-page .panel{padding:15px}.tasks-page .calendar-grid{gap:5px}.tasks-page .calendar-day{min-height:33px;border-radius:8px}.tasks-page .task-card{padding:15px}}
</style>
@endpush

@section('content')
<main class="tasks-page">
    <header class="intro">
        <p class="eyebrow">Make room for what matters</p>
        <div class="title-row">
            <h1 class="page">Your tasks</h1>
            <span class="streak" aria-label="{{ $streak }} day streak">🔥 {{ $streak }} day streak</span>
        </div>
        <p class="sub">A little clarity for everything on your plate.</p>
    </header>

    @if(session('success'))
        <p class="notice" role="status">{{ session('success') }}</p>
    @endif

    <div class="actions">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary"><span aria-hidden="true">＋</span> New task</a>
        <a href="{{ route('goals.index') }}" class="btn btn-secondary">View goals <span aria-hidden="true">→</span></a>
    </div>

    <section class="panel" aria-labelledby="calendar-title">
        <div class="panel-heading">
            <div>
                <h2 id="calendar-title">{{ \Carbon\Carbon::create($currentYear, $currentMonth, 1)->format('F Y') }}</h2>
                <p>A calm view of your month</p>
            </div>
        </div>

        <div class="calendar-grid" role="group" aria-label="Task calendar for {{ \Carbon\Carbon::create($currentYear, $currentMonth, 1)->format('F Y') }}">
            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)
                <div class="weekday">{{ $weekday }}</div>
            @endforeach

            @php
                $leadingDays = \Carbon\Carbon::create($currentYear, $currentMonth, 1)->dayOfWeek;
            @endphp
            @for($blank = 0; $blank < $leadingDays; $blank++)
                <div aria-hidden="true"></div>
            @endfor

            @foreach($calendar as $day => $status)
                @php
                    $statusLabel = match($status) {
                        'orange' => 'Tasks scheduled',
                        'red' => 'Overdue tasks',
                        default => 'No tasks due',
                    };
                    $dayClass = match($status) {
                        'orange' => 'due',
                        'red' => 'overdue',
                        default => 'free',
                    };
                    $isToday = $currentMonth === now()->month && $currentYear === now()->year && (int) $day === now()->day;
                @endphp
                <div class="calendar-day {{ $dayClass }} {{ $isToday ? 'today' : '' }}" aria-label="{{ \Carbon\Carbon::create($currentYear, $currentMonth, $day)->format('F j') }}: {{ $statusLabel }}" @if($isToday) aria-current="date" @endif>
                    {{ $day }}
                </div>
            @endforeach
        </div>

        <div class="calendar-legend" aria-label="Calendar legend">
            <span class="legend-item"><span class="legend-dot" style="background:#dbe4f1"></span>Clear</span>
            <span class="legend-item"><span class="legend-dot" style="background:#e5ad39"></span>Tasks scheduled</span>
            <span class="legend-item"><span class="legend-dot" style="background:#ce756c"></span>Overdue</span>
        </div>
    </section>

    <section aria-labelledby="task-list-title">
        <div class="task-heading">
            <h2 id="task-list-title">The list</h2>
            <span class="task-count">{{ $tasks->count() }} {{ \Illuminate\Support\Str::plural('task', $tasks->count()) }}</span>
        </div>

        @if($tasks->isEmpty())
            <div class="empty-state">
                <h3>A fresh start</h3>
                <p>No tasks yet. Add one when you’re ready to make a little progress.</p>
            </div>
        @else
            <div class="task-list">
                @foreach($tasks as $task)
                    <article class="task-card">
                        <div class="task-topline">
                            <p class="task-goal">{{ $task->goal ? $task->goal->title : 'Standalone task' }}</p>
                            <span class="status {{ $task->status === 'completed' ? 'completed' : 'pending' }}">{{ $task->status === 'completed' ? 'Completed' : 'In progress' }}</span>
                        </div>
                        <h3>{{ $task->title }}</h3>
                        @if($task->recurrence)
                            <span class="task-repeat">Repeats {{ ucfirst($task->recurrence) }}</span>
                        @endif
                        <div class="task-footer">
                            <p class="task-due">
                                @if($task->due_at)
                                    Due {{ $task->due_at->format('M j, Y · g:i A') }}
                                @else
                                    No deadline
                                @endif
                            </p>
                            @if($task->status === 'pending')
                                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                    @csrf
                                    <button type="submit" class="complete-btn">Mark done</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection
