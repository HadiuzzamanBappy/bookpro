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

            <!-- slider section -->
            @include('home.basic.slider')
            <!-- end slider section -->
        </div>
        <!-- end hero area -->

        <!-- shop section -->
        @include('home.basic.shop')
        <!-- end shop section -->

        <!-- contact section -->
        @include('home.basic.contact')
        <!-- end contact section -->

        <!-- info section -->
        @include('home.basic.footer')
        <!-- end info section -->

        @include('home.basic.js')

    </body>

</html>
