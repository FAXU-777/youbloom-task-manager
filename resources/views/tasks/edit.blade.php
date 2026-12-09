@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Task</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('tasks.update', $task) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text"
               id="title"
               name="title"
               class="form-control"
               value="{{ old('title', $task->title) }}"
               required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description"
                  name="description"
                  class="form-control"
                  rows="4">{{ old('description', $task->description) }}</textarea>
    </div>

    <div class="form-group">
        <label for="status">Status</label>

        <select id="status" name="status" class="form-control" required>

            <option value="Pending"
                {{ old('status', $task->status) === 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Completed"
                {{ old('status', $task->status) === 'Completed' ? 'selected' : '' }}>
                Completed
            </option>

        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Update Task
    </button>

    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection