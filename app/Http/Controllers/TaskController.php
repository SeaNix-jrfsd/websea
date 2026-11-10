<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tasks = $user->tasks()->orderBy('due_at')->get();

        // --- Build the Calendar Data ---
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $daysInMonth = now()->daysInMonth;
        $calendar = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = now()->setDay($day)->startOfDay();

            // Find tasks due on this specific day
            $dayTasks = $tasks->filter(function ($task) use ($date) {
                return $task->due_at && $task->due_at->isSameDay($date);
            });

            $status = 'green'; // Free day

            if ($dayTasks->isNotEmpty()) {
                $hasOverdue = $dayTasks->contains(function ($task) {
                    return $task->status === 'pending' && $task->due_at->isPast();
                });

                $status = $hasOverdue ? 'red' : 'orange';
            }

            $calendar[$day] = $status;
        }

        return view('tasks.index', compact('tasks', 'calendar', 'currentMonth', 'currentYear'));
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
        ]);

        Auth::user()->tasks()->create([
            'goal_id' => $validated['goal_id'] ?? null,
            'title' => $validated['title'],
            'due_at' => $validated['due_at'],
            'reminder_at' => $validated['reminder_at'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }
}
