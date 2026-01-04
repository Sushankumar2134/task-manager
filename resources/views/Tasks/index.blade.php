@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
</div>

<div class="row mb-4">
    <div class="col">
        <div class="card bg-warning text-white">
            <div class="card-body">
                Pending: {{ $pendingTasks }}
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-success text-white">
            <div class="card-body">
                Completed: {{ $completedTasks }}
            </div>
        </div>
    </div>
</div>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}"
           class="form-control" placeholder="Search tasks...">
</form>

<div class="mb-3">
    <a href="/" class="btn btn-sm btn-dark">All</a>
    <a href="/?status=pending" class="btn btn-sm btn-warning">Pending</a>
    <a href="/?status=completed" class="btn btn-sm btn-success">Completed</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Title</th>
            <th>Priority</th>
            <th>Status</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($tasks as $task)
        <tr>
            <td>
                <strong>{{ $task->title }}</strong><br>
                <small>{{ $task->description }}</small>
            </td>
            <td>{{ ucfirst($task->priority) }}</td>
            <td>{{ ucfirst($task->status) }}</td>
            <td>
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">Edit</a>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">No tasks found</td>
        </tr>
    @endforelse
    </tbody>
</table>

@endsection
