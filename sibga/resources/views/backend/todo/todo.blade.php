@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Task Lists</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Task</th>
                        <th>Deadline</th>
                        <th>Assign To</th>
                        <th>Assign By</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td class="text-wrap">{{ $task->task_name }}</td>
                        <td>
                            {{ $diff = Carbon\Carbon::parse($task->date)->diffForHumans() }}
                        </td>
                        <td>{{ $task->rel_to_user2->name }}</td>
                        <td>{{ $task->rel_to_user->name }}</td>
                        <td>
                            <span class="badge badge-{{ $task->status==0?'secondary':'success' }}">{{ $task->status==0?'undone':'done' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('todo.delete', $task->id) }}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add New Task</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('todo.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Task Name</label>
                        <input type="text" class="form-control" name="task_name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="date" class="form-control" name="date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign To</label>
                        <select name="assign_to" class="form-control">
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Add Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection