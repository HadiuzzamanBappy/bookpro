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
        <div class="page-content edit-product">
            <div class="page-header no-margin-bottom">
                <div class="container-fluid">
                    <h2 class="h5 no-margin-bottom">Edit Product</h2>
                </div>
            </div>
            <section class="padding-top-sm">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="block">
                              <div class="block-body">
                                <form class="form-horizontal" method="post" action="{{url('update_product',$product->id)}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Title</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="title" value="{{$product->title}}" placeholder="Product Title" class="form-control form-control-success" required>
                                            <small class="form-text">It is your product title.</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Author</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="author" value="{{$product->author}}" placeholder="Product Author" class="form-control form-control-success" required>
                                            <small class="form-text">He who writes or own this product.</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Description</label>
                                        <div class="col-sm-9">
                                            <textarea type="textarea" name="description" placeholder="Enter Your Product Description" class="form-control form-control-success" rows="5" required>{{$product->description}}</textarea>
                                            <small class="form-text">About the product.</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Price</label>
                                        <div class="col-sm-9">
                                            <input type="number" name="price" value="{{$product->price}}" placeholder="Enter Your Product Price" class="form-control form-control-success">
                                            <small class="form-text">Your Product Price. 0 means free.</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Quantity</label>
                                        <div class="col-sm-9">
                                            <input type="number" name="quantity" value="{{$product->quantity}}" placeholder="Enter Your Product Quantity" class="form-control form-control-success">
                                            <small class="form-text">Your Product Quantity. -1 means downloadable.</small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Category</label>
                                        <div class="col-sm-9">
                                          <select name="category" class="form-control mb-3">
                                            <option value="">Select a category</option>
                                            @foreach($category as $category)
                                                @if($category->category_name == $product->category)
                                                    <option selected value="{{$category->category_name}}">{{$category->category_name}}</option>
                                                @else
                                                    <option value="{{$category->category_name}}">{{$category->category_name}}</option>
                                                @endif
                                            @endforeach
                                          </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-3 form-control-label">Product Image</label>
                                        <div class="col-sm-9 row">
                                            <img class="col col-sm-2" src="/products/{{$product->image}}" alt="No Image">
                                            <div class="col col-sm-10 d-flex flex-column justify-content-center">
                                                <input type="file" name="image" class="form-control form-control-success">
                                                <small class="form-text">Here is the product image.</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-9 offset-sm-3">
                                            <input type="submit" value="Update Product" class="btn btn-primary">
                                        </div>
                                    </div>
                                </form>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
