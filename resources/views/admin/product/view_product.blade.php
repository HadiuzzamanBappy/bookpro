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
                    <h2 class="h5 no-margin-bottom">Products</h2>
                    <form class="form-inline" action="{{url('search_product')}}" method="get">
                        @csrf
                        <div class="form-group">
                          <input type="text" name="search" placeholder="Type to search" class="mr-sm-3 form-control form-control">
                        </div>
                        <div class="form-group">
                          <input type="submit" value="Search" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
            <section class="padding-top-sm no-padding-bottom body">
                <ul class="container-fluid prod-list">
                    @foreach($products as $product)
                    <li class="prod-item">
                        <div class="image">
                            <img src="products/{{$product->image}}" alt="image">
                        </div>
                        <div class="details">
                            <span class="category">{{$product->category}}</span>
                            <h3 class="title">{{$product->title}}</h3>
                            <span class="author">by {{$product->author}}</span>
                            <p class="description">{!!Str::limit($product->description,150)!!}</p>
                            <div class="inquiry">
                                <h5 class="price">
                                    @if($product->price == 0)
                                        Free
                                    @else
                                        ট {{$product->price}}
                                    @endif
                                </h5>
                                @if($product->quantity == -1)
                                    <a href="products/{{$product->image}}" download="{{$product->title}}">Download Now</a>
                                @else
                                    <span class="quantity">( {{$product->quantity}} items left)</span>
                                @endif
                            </div>
                            <div class="cta-action">
                                <a class="btn btn-outline-warning btn-sm"
                                href="{{url('edit_product',$product->id)}}">Edit</a>
                                <a class="btn btn-outline-danger btn-sm" onclick="deleteProdConfirmation(event)"
                                href="{{url('delete_product',$product->id)}}">Delete</a>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </section>
            <div class="pagination">
                {{$products->onEachSide(1)->links()}}
            </div>
        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
