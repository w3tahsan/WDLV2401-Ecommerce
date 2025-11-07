@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>My Tasks</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Task</th>
                        <th>Deadline</th>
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
                        <td>{{ $task->rel_to_user->name }}</td>
                        <td>
                            <span class="badge badge-{{ $task->status==0?'secondary':'success' }}">{{ $task->status==0?'undone':'done' }}</span>
                        </td>
                        <td>
                            <a class="btn btn-success done_btn" data-id="{{ $task->id }}" data-toggle="modal" data-target="#exampleModal">Done</a>
                            <a href="{{ route('todo.delete', $task->id) }}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Your Comments</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{route('status.done')}}" method="POST">
            @csrf
        <div class="modal-body">
            <div class="mb-3">
                <input type="hidden" name="task_id" id="task_id">
                <textarea name="comments" class="form-control" cols="30" rows="10"></textarea>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('script')
  <script>
    let btn = document.querySelector('.done_btn');
    let value = document.querySelector('.done_btn').dataset.id;
    let task_id = document.querySelector('#task_id');
    btn.onclick = function(){
        task_id.value = value
    }
  </script>
@endsection