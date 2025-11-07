@extends('admin')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3>Coupon List</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>SL</th>
                            <th>Coupon</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Validity</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($coupons as $sl => $coupon)
                            <tr>
                                <td>{{ $sl + 1 }}</td>
                                <td>{{ $coupon->coupon }}</td>
                                <td>{{ $coupon->amount }}</td>
                                <td>{{ $coupon->type==1?'Percentage':'Solid' }}</td>
                                <td>{{ $coupon->validity }}</td>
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
                    <h3>Add Coupon</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('coupon.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="">Coupon</label>
                            <input type="text" name="coupon" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Amount</label>
                            <input type="text" name="amount" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Type</label>
                            <select name="type" class="form-control">
                                <option value="1">Percentage</option>
                                <option value="2">Solid</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="">Validity</label>
                            <input type="date" class="form-control" name="validity">
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Add Coupon</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
