<section class="shop_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Latest Products
        </h2>
      </div>
      <div class="row">
        @foreach($product as $products)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{url('product_details',$products->id)}}">
              <div class="img-box">
                <img src="products/{{$products->image}}" alt="">
              </div>
              <div class="detail-box">
                <h6>{{$products->title}}</h6>
                <h6>
                  @if($products->price == 0)
                  <span>Free</span>
                  @else
                  Price: <span>{{$products->price}}</span>
                  @endif
                </h6>
              </div>
              <div class="home-cta">
                <a class="btn btn-danger btn-add-cart" href="{{url('add_cart',$products->id)}}">Add to cart</a>
              </div>
            </a>
          </div>
        </div>
        @endforeach
      </div>
      <!-- <div class="btn-box">
        <a href="">
          View All Products
        </a>
      </div> -->
    </div>
</section>