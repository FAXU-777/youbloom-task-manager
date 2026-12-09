@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Tasks</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        + Create Task
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->created_at->format('d M Y') }}</td>

                    

                    <td>
                        @if ($task->status === 'Completed')
                            <span class="badge badge-success">Completed</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </td>

                   <td>
    <a href="{{ route('tasks.edit', $task) }}"
       class="btn btn-sm btn-primary">
        Edit
    </a>

    <form action="{{ route('tasks.toggleStatus', $task) }}"
      method="POST" class="d-inline">

    @csrf
    @method('PATCH')

    <button type="submit" class="btn btn-sm btn-success">
        {{ $task->status === 'Pending' ? 'Complete' : 'Reopen' }}
    </button>

</form>
    <button type="button"
            class="btn btn-sm btn-danger"
            data-toggle="modal"
            data-target="#deleteModal{{ $task->id }}">
        Delete
    </button>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        No tasks found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach ($tasks as $task)

<div class="modal fade" id="deleteModal{{ $task->id }}" tabindex="-1"
     aria-labelledby="deleteLabel{{ $task->id }}" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deleteLabel{{ $task->id }}">
                    Confirm Deletion
                </h5>
            </div>

            <div class="modal-body">
                Are you sure you want to delete "{{ $task->title }}"?
                This action cannot be undone.
            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    Cancel
                </button>

                <form action="{{ route('tasks.destroy', $task) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

@endforeach


@endsection