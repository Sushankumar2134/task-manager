<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Task::query();

        
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        
        $query->orderByRaw("
            CASE priority
                WHEN 'high' THEN 1
                WHEN 'medium' THEN 2
                WHEN 'low' THEN 3
            END
        ");

        
        $tasks = $query->latest()->get();

    
        $pendingTasks   = Task::where('status', 'pending')->count();
        $completedTasks = Task::where('status', 'completed')->count();

        return view('tasks.index', compact(
            'tasks',
            'pendingTasks',
            'completedTasks'
        ));
    }


    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required',
            'priority' => 'required'
        ]);

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'status'      => 'pending'
        ]);

        return redirect('/')->with('success', 'Task added successfully');
    }

    
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update(
            $request->only([
                'title',
                'description',
                'priority',
                'status'
            ])
        );

        return redirect('/')->with('success', 'Task updated successfully');
    }

   
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect('/')->with('success', 'Task deleted successfully');
    }
}
