<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Task;
use App\Models\TaskCompletion;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tasks = $user->tasks()->orderBy('due_at')->get();

        $today = now()->toImmutable()->startOfDay();
        $completionDates = TaskCompletion::query()
            ->where('user_id', $user->id)
            ->whereDate('completed_on', '<=', $today->toDateString())
            ->distinct()
            ->pluck('completed_on')
            ->map(fn ($date) => CarbonImmutable::parse($date)->toDateString())
            ->flip();

        $streakDate = $completionDates->has($today->toDateString())
            ? $today
            : $today->subDay();
        $streak = 0;

        while ($completionDates->has($streakDate->toDateString())) {
            $streak++;
            $streakDate = $streakDate->subDay();
        }

        $currentMonth = now()->month;
        $currentYear = now()->year;
        $daysInMonth = now()->daysInMonth;
        $calendar = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = now()->setDay($day)->startOfDay();

            $dayTasks = $tasks->filter(function ($task) use ($date) {
                return $task->due_at && $task->due_at->isSameDay($date);
            });

            $status = 'green';

            if ($dayTasks->isNotEmpty()) {
                $hasOverdue = $dayTasks->contains(function ($task) {
                    return $task->status === 'pending' && $task->due_at->isPast();
                });

                $status = $hasOverdue ? 'red' : 'orange';
            }

            $calendar[$day] = $status;
        }

        return view('tasks.index', compact('tasks', 'calendar', 'currentMonth', 'currentYear', 'streak'));
    }

    public function create()
    {
        $goals = Auth::user()->goals()->get();
        return view('tasks.create', compact('goals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'goal_id' => 'nullable|exists:goals,id',
            'due_at' => 'required|date',
            'reminder_at' => 'nullable|date',
            'recurrence' => 'nullable|string|in:daily,weekly,monthly',
        ]);

        Auth::user()->tasks()->create([
            'goal_id' => $validated['goal_id'] ?? null,
            'title' => $validated['title'],
            'due_at' => $validated['due_at'],
            'reminder_at' => $validated['reminder_at'] ?? null,
            'recurrence' => $validated['recurrence'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function complete(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->completions()->create([
            'user_id' => Auth::id(),
            'completed_on' => now()->toDateString(),
        ]);

        if ($task->recurrence !== 'daily') {
            $task->update(['status' => 'completed']);
        }

        return redirect()->route('tasks.index')->with('success', 'Task marked as done!');
    }
}
