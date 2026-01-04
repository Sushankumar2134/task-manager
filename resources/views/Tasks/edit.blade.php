@extends('layouts.app')

@section('content')
<h2>Edit Task</h2>

<form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf
    @method('PUT')

    <input class="form-control mb-2" name="title" value="{{ $task->title }}">
    <textarea class="form-control mb-2" name="description">{{ $task->description }}</textarea>

    <select class="form-control mb-2" name="priority">
        <option value="low" {{ $task->priority=='low'?'selected':'' }}>Low</option>
        <option value="medium" {{ $task->priority=='medium'?'selected':'' }}>Medium</option>
        <option value="high" {{ $task->priority=='high'?'selected':'' }}>High</option>
    </select>

    <select class="form-control mb-3" name="status">
        <option value="pending" {{ $task->status=='pending'?'selected':'' }}>Pending</option>
        <option value="completed" {{ $task->status=='completed'?'selected':'' }}>Completed</option>
    </select>

    <button class="btn btn-primary">Update</button>
    <a href="/" class="btn btn-secondary">Back</a>
</form>
@endsection
