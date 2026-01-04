@extends('layouts.app')

@section('content')
<h2>Add Task</h2>

<form method="POST" action="{{ route('tasks.store') }}">
    @csrf

    <input class="form-control mb-2" name="title" placeholder="Title" required>
    <textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>

    <select class="form-control mb-3" name="priority">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
    </select>

    <button class="btn btn-success">Save</button>
    <a href="/" class="btn btn-secondary">Back</a>
</form>
@endsection
