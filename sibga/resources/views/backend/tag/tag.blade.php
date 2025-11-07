@extends('admin')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>All Tags</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th> 
                        <th>Tag</th> 
                        <th>Action</th> 
                    </tr>
                    @foreach ($tags as $index=>$tag)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $tag->tag_name }}</td>
                        <td>
                            <a href="" class="btn btn-danger">Delete</a>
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
                <h3>Add New Tag</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('tag.store') }}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-between">
                        <label for="" class="form-label">Tag Name </label>
                        <span class="cursor-pointer" onclick="addinput()"><i class="fa fa-plus"></i> add input</span>
                    </div>
                    <div class="main">
                        <div class="mb-3">
                            <input type="text" name="tag_name[]" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                       <button class="btn btn-primary" type="submit">Add Tag</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function addinput(){
        let main = document.querySelector('.main');
        let div = document.createElement('div');
        div.classList.add('mb-3')
        let newInput = document.createElement('input');
        newInput.classList.add('form-control')
        newInput.setAttribute('type', 'text')
        newInput.setAttribute('name', 'tag_name[]')
        div.appendChild(newInput)
        main.appendChild(div);        
        
    }
</script>
@endsection