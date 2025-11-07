@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3>Add New Product</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('store.product') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="product_name" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="mb-3">
                                <label class="form-label">Product discount</label>
                                <input type="number" name="discount" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control" id="category">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)                                        
                                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Sub Category</label>
                                <select name="subcategory_id" class="form-control" id="subcategory">
                                    <option value="">Select Sub Category</option>
                                    @foreach ($subcategories as $subcategory)                                        
                                        <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Tag</label>
                                <select id="select-gear" name="tag[]" class="demo-default" multiple placeholder="Select gear...">
                                    <option value="">Select Tag...</option>
                                    <optgroup label="Climbing">
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->tag_name }}</option>
                                        @endforeach
                                    </optgroup>
  
                                  </select>   
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Short Description</label>
                                <input name="short_desp" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Long Description</label>
                                <textarea id="summernote" name="long_desp" class="form-control" cols="30" rows="10"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Preview</label>
                                <input type="file" name="preview" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Thumbnails</label>
                                <input type="file" name="thumbs[]" class="form-control" multiple>
                            </div>
                        </div>
                        <div class="col-lg-6 m-auto pt-5">
                            <div class="mb-5">
                               <button type="submit" class="btn btn-primary form-control">Add Product</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $('#select-gear').selectize({ sortField: 'text' })
    $('#summernote').summernote();
</script>

<script>
    let category = document.querySelector('#category');
    let subcategory = document.querySelector('#subcategory');
    category.onchange = function(){
        let category_id = $(this).children("option:selected").val()

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            
            url:'/getSubcategory',
            type:'POST',
            data:{'category_id':category_id},
            success: function (data) {
               subcategory.innerHTML = data;
            }

        })


    }
</script>

@if (session('success'))
    <script>
        Swal.fire({
        position: "top-end",
        icon: "success",
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 1500
        });
    </script>
@endif

@endsection