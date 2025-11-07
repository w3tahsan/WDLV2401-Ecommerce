@extends('admin')

@section('content')
<div class="row">
    <div class="col-lg-8 m-auto">
        <div class="card">
            <div class="card-header">
                <h3>Trash Category List</h3>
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
                    @forelse ($trashed as $index=>$category)                        
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $category->category_name}}</td>
                        <td><img src="{{ asset('uploads/category')}}/{{ $category->category_image}}" alt=""></td>
                        <td>{{ $category->slug}}</td>
                        <td>
                            <a href="{{ route('restore.category', $category->id) }}" class="btn btn-success">restore</a>
                            <a data-link="{{ route('pdelete.category', $category->id) }}"  class="btn btn-danger del">Delete</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center" colspan="5">No Trashed Found</td>
                    </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script>
        let del = document.querySelectorAll('.del');
        let delArr = Array.from(del)
        
        delArr.map(item => {
            item.addEventListener('click', function(e){
                let link = e.target.dataset.link;
                Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                }
                });
            })
        })
    </script>

    @if (session('del_success'))
        <script>
            Swal.fire({
            position: "top-end",
            icon: "success",
            title: "{{ session('del_success') }}",
            showConfirmButton: false,
            timer: 1500
            });
        </script>
    @endif
@endsection