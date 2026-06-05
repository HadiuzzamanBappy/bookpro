<!DOCTYPE html>
<html>

<head>
  @include('home.css')
</head>

<body>
    <!-- start hero area -->
    <div class="hero_area">
    <!-- header section strats -->
    @include('home.header')
    <!-- end header section -->
    </div>
    <!-- end hero area -->

    <!-- product details -->
    <section class="prod-details-section layout_padding">
        <div class="container product-container">
            <!-- left side -->
            <div class="img-card">
                <img src="/products/{{$product->image}}" alt="" id="featured-image">
                <!-- small img -->
                <div class="small-Card">
                    <img src="/products/{{$product->image}}" alt="" class="small-Img">
                    <img src="/products/{{$product->image}}" alt="" class="small-Img">
                    <img src="/products/{{$product->image}}" alt="" class="small-Img">
                    <img src="/products/{{$product->image}}" alt="" class="small-Img">
                </div>
            </div>
            <!-- Right side -->
            <div class="product-info">
                <span class="category">{{$product->category}}</span>
                <h3 class="title">{{$product->title}}</h3>
                <p class="author">by {{$product->author}}</p>
                <h5 class="price">Price: <strong>{{$product->price}}</strong></h5>
                <span class="quantity">{{$product->quantity}} items left</span>
                <p class="description">{{$product->description}}</p>

                <div class="sel-quantity">
                    <a class="btn btn-danger btn-add-cart" href="{{url('add_cart',$product->id)}}">Add to cart</a>
                </div>

                <div class="delivery-details">
                    <div class="title-block">
                        <h5>Delivery:</h5>
                        <p>Free standard shipping on orders over $35 before tax, plus free returns.</p>
                    </div>
                    <div class="delivery">
                        <p>TYPE</p> <p>HOW LONG</p> <p>HOW MUCH</p>
                    </div>
                    <hr>
                    <div class="delivery">
                        <p>Standard delivery</p>
                        <p>1-4 business days</p>
                        <p>$4.50</p>
                    </div>
                    <hr>
                    <div class="delivery">
                        <p>Express delivery</p>
                        <p>1 business day</p>
                        <p>$10.00</p>
                    </div>
                    <hr>
                    <div class="delivery">
                        <p>Pick up in store</p>
                        <p>1-3 business days</p>
                        <p>Free</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- info section -->
    @include('home.footer')
    <!-- end info section -->

    <script>
        let featuedImg = document.getElementById('featured-image');
        let smallImgs = document.getElementsByClassName('small-Img');

        smallImgs[0].addEventListener('click', () => {
            featuedImg.src = smallImgs[0].src;
            smallImgs[0].classList.add('sm-card')
            smallImgs[1].classList.remove('sm-card')
            smallImgs[2].classList.remove('sm-card')
            smallImgs[3].classList.remove('sm-card')
            smallImgs[4].classList.remove('sm-card')
        })
        smallImgs[1].addEventListener('click', () => {
            featuedImg.src = smallImgs[1].src;
            smallImgs[0].classList.remove('sm-card')
            smallImgs[1].classList.add('sm-card')
            smallImgs[2].classList.remove('sm-card')
            smallImgs[3].classList.remove('sm-card')
            smallImgs[4].classList.remove('sm-card')
        })
        smallImgs[2].addEventListener('click', () => {
            featuedImg.src = smallImgs[2].src;
            smallImgs[0].classList.remove('sm-card')
            smallImgs[1].classList.remove('sm-card')
            smallImgs[2].classList.add('sm-card')
            smallImgs[3].classList.remove('sm-card')
            smallImgs[4].classList.remove('sm-card')
        })
        smallImgs[3].addEventListener('click', () => {
            featuedImg.src = smallImgs[3].src;
            smallImgs[0].classList.remove('sm-card')
            smallImgs[1].classList.remove('sm-card')
            smallImgs[2].classList.remove('sm-card')
            smallImgs[3].classList.add('sm-card')
            smallImgs[4].classList.remove('sm-card')
        })
        smallImgs[4].addEventListener('click', () => {
            featuedImg.src = smallImgs[4].src;
            smallImgs[0].classList.remove('sm-card')
            smallImgs[1].classList.remove('sm-card')
            smallImgs[2].classList.remove('sm-card')
            smallImgs[3].classList.remove('sm-card')
            smallImgs[4].classList.add('sm-card')
        })
    </script>
    @include('home.js')

</body>

</html>
