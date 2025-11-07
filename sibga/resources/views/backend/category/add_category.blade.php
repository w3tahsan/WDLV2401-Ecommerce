@extends('admin')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Category List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Slug</th>
                        <th>Action</th>
                    </tr>
                    @forelse ($categories as $index=>$category)                        
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $category->category_name}}</td>
                        <td><img src="{{ asset('uploads/category')}}/{{ $category->category_image}}" alt=""></td>
                        <td>{{ $category->slug}}</td>
                        <td>
                            <a href="{{ route('edit.category', $category->id) }}" class="btn btn-primary">Edit</a>
                            <a href="{{ route('delete.category',$category->id) }}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center" colspan="5">No Category Found</td>
                    </tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header">
                <h3>Subcategory List</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($categories as $category)
                        <div class="col-lg-6">
                            <div class="card my-2">
                                <div class="card-header d-flex justify-content-between">
                                    <h4>{{ $category->category_name }}</h4>
                                    <img width="40" src="{{ asset('uploads/category') }}/{{ $category->category_image }}" alt="">
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>SL</th>
                                            <th>Subcategory</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($category->rel_to_subcategory as $index=>$subcategory)
                                            <tr>
                                                <td>{{ $index+1 }}</td>
                                                <td>{{ $subcategory->subcategory_name }}</td>
                                                <td>
                                                    <a href="{{ route('edit.subcategory', $subcategory->id) }}" class="btn btn-info">Edit</a>
                                                    <a href="" class="btn btn-danger">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add New Category</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
               <form action="{{ route('store.category') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" class="form-control">
                    @error('category_name')
                        <strong class="text-danger">{{ $message }}</strong>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Category Image</label>
                    <input type="file" name="category_image" class="form-control">
                    @error('category_image')
                        <strong class="text-danger">{{ $message }}</strong>
                    @enderror
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
               </form>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">
                <h3>Add New Sub Category</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
               <form action="{{ route('store.subcategory') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub Category Name</label>
                    <input type="text" name="subcategory_name" class="form-control">
                
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Add Sub Category</button>
                </div>
               </form>
            </div>
        </div>
    </div>
</div>
@endsection