<!DOCTYPE html>
<html>

<head>
  @include('home.basic.css')
</head>

<body>
    <!-- start hero area -->
    <div class="hero_area">
    <!-- header section strats -->
    @include('home.basic.header')
    <!-- end header section -->
    </div>
    <!-- end hero area -->

    <!-- cart details -->
    <section class="view-cart-section layout_padding">
        <div class="container">
            <div class="total-product">
                <?php
                    $total_value = 0;
                ?>
                <table class="cart-details">
                    @if( $count == 0)
                        <tr class="header">
                            <th>Your Cart is Empty</th>
                        </tr>
                    @else
                        <tr class="header">
                            <th>Image</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                        @foreach($cart as $cart)
                        <tr class="data">
                            <td><img src="products/{{$cart->product->image}}" alt=""></td>
                            <td>{{$cart->product->title}}</td>
                            <td>BDT {{$cart->product->price}}</td>
                            <td><a class="btn btn-danger" href="{{url('delete_product_cart',$cart->id)}}">Delete</a></td>
                        </tr>
                        <?php
                        $total_value = $total_value + $cart->product->price;
                        ?>
                        @endforeach
                    @endif
                </table>
                @if( $total_value != 0)
                    <div class="cart-input">
                        <form action="{{ url("confirm_order") }}" method="post">
                            @csrf
                            <div class="input">
                                <label for="name" class="label">Reciever Name</label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}">
                            </div>
                            <div class="input">
                                <label for="" class="label">Reciever Address</label>
                                <textarea name="address">{{ Auth::user()->address }}</textarea>
                            </div>
                            <div class="input">
                                <label for="" class="label">Reciever Name</label>
                                <input type="text" name="phone" value="{{ Auth::user()->phone }}">
                            </div>
                            <div class="input total-price">
                                <h4>Total Price is : BDT {{ $total_value }}</h4>
                                <input class="btn btn-success" type="submit" value="Place Order">
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- info section -->
    @include('home.basic.footer')
    <!-- end info section -->
    @include('home.basic.js')

</body>

</html>
