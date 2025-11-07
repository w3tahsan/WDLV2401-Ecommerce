@extends('admin')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3>Order List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Order ID</th>
                        <th>Total</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($orders as $sl=>$order)
                    <tr>
                        <td>{{ $sl+1 }}</td>
                        <td>{{ $order->order_id }}</td>
                        <td>{{ $order->total }}</td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($order->status == 0)
                                <span class="badge badge-light">Pending</span>
                            @elseif ($order->status == 1)
                                <span class="badge badge-primary">Processing</span>
                            @elseif ($order->status == 2)
                                <span class="badge badge-info">Shipped</span>
                            @elseif ($order->status == 3)
                                <span class="badge badge-success">Delivered</span>
                            @else
                                <span class="badge badge-danger">Cancel</span>
                            @endif
                        </td>
                        <td class="d-flex"> 
                            <a href="{{ route('download.invoice', $order->order_id) }}" class="mr-2 btn btn-primary">Download Invoice</a>
                            <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                Change Status
                            </button>
                            <form action="{{ route('order.status', $order->id) }}" method="POST">
                                @csrf
                                <div class="dropdown-menu">
                                    <button class="dropdown-item" name="status" type="submit" value="0">Pending</button>
                                    <button class="dropdown-item" name="status" type="submit" value="1">Processing</button>
                                    <button class="dropdown-item" name="status" type="submit" value="2">Shipped</button>
                                    <button class="dropdown-item" name="status" type="submit" value="3">Delivered</button>
                                    <button class="dropdown-item" name="status" type="submit" value="4">Cancel</button>
                                </div>
                            </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
@endsection