@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-6 m-auto">
        <div class="card mt-3">
            <div class="card-header">
                <h3>Edit Sub Category</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
               <form action="{{ route('update.subcategory', $subcategory->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $subcategory->category_id == $category->id?'selected':'' }}>{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub Category Name </label>
                    <input type="text" name="subcategory_name" class="form-control" value="{{ $subcategory->subcategory_name }}">
                
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update Sub Category</button>
                </div>
               </form>
            </div>
        </div>
    </div>
</div>
@endsection