@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3>Product List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Preview</th>
                        <th>Thumbnails</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($products as $index=>$product)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $product->sku }}</td>
                        <td class="text-wrap">{{ $product->product_name }}</td>
                        <td>
                            <img src="{{ asset('uploads/product/preview') }}/{{ $product->preview }}" alt="">
                        </td>
                        <td>
                            @foreach (App\Models\Thumbnail::where('product_id', $product->id)->get() as $thumb)
                                <img src="{{ asset('uploads/product/thumbnails') }}/{{ $thumb->thumb }}" alt="">
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('inventory', $product->id) }}" class="btn btn-success">Inventory</a>
                            <a href="" class="btn btn-info">View</a>
                            <a href="{{ route('product.delete', $product->id) }}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
@endsection