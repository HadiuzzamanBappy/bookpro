<!DOCTYPE html>
<html>
  <head>
    @include('admin.basic.css')
  </head>
  <body>
    @include('admin.basic.header')
    <div class="d-flex align-items-stretch">
        <!-- Sidebar Navigation-->
        @include('admin.basic.sidebar')
        <!-- Sidebar Navigation end-->
        <div class="page-content view-product">
            <div class="page-header no-margin-bottom">
                <div class="container-fluid">
                    <h2 class="h5 no-margin-bottom">Orders</h2>
                </div>
            </div>
            <section class="padding-top-sm">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="block">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover order-details">
                                        <thead>
                                            <tr class="header">
                                                <th>Name</th>
                                                <th>Address</th>
                                                <th>Phone</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Price</th>
                                                <th>Status</th>
                                                <th>Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order as $order)
                                                <tr class="data">
                                                    <td>{{$order->name}}</td>
                                                    <td>{{$order->rec_address}}</td>
                                                    <td>BDT {{$order->phone}}</td>
                                                    <td><img src="products/{{$order->product->image}}" alt=""></td>
                                                    <td>{{$order->product->title}}</td>
                                                    <td>BDT {{$order->product->price}}</td>
                                                    @if($order->status == 'In Progress')
                                                        <td>{{$order->status}}</td>
                                                        <td>
                                                            <div class="update-action">
                                                                <a class="btn btn-outline-info" href="{{ url('update_order_status',[$order->id, 'status' => 'Processing'])}}">Processing</a>
                                                                <a class="btn btn-outline-success" href="{{ url('update_order_status',[$order->id, 'status' => 'Delivered'])}}">Delivered</a>
                                                            </div>
                                                        </td>
                                                    @elseif($order->status == 'Processing')
                                                        <td style="color: burlywood;">{{$order->status}}</td>
                                                        <td>
                                                            <div class="update-action">
                                                                <a class="btn btn-outline-success" href="{{ url('update_order_status',[$order->id, 'status' => 'Delivered'])}}">Delivered</a>
                                                                <a class="btn btn-outline-danger" href="{{ url('update_order_status',[$order->id, 'status' => 'In Progress'])}}">Reset</a>
                                                            </div>
                                                        </td>
                                                    @else
                                                        <td style="color: green">{{$order->status}}</td>
                                                        <td>
                                                            <div class="update-action">
                                                                <a class="btn btn-outline-danger" href="{{ url('update_order_status',[$order->id, 'status' => 'In Progress'])}}">Reset</a>
                                                            </div>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            {{-- <div class="pagination">
                {{$order->onEachSide(1)->links()}}
            </div> --}}
        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
