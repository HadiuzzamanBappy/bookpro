<header class="header_section">
    <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span>
                Book Pro
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/') }}">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item {{ Request::is('shop') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('shop') }}">Shop</a>
                </li>
                <li class="nav-item {{ Request::is('why_us') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('why_us') }}">Why Us</a>
                </li>
                <li class="nav-item {{ Request::is('testimonial') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('testimonial') }}">Testimonial</a>
                </li>
                <li class="nav-item {{ Request::is('contact_us') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('contact_us') }}">Contact Us</a>
                </li>
            </ul>
            <div class="user_option">
                @if (Route::has('login'))
                    @auth
                        <a class="shopping-cart" href="{{ url('view_cart') }}">
                            <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                            <span class="count">{{ $count }}</span>
                        </a>
                        <a class="user-profile" href="{{ route('profile.edit') }}">
                            <i class="fa fa-user-circle-o" aria-hidden="true"></i>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <input class="btn btn-danger" type="submit" value="Logout">
                        </form>
                    @else
                        <a href="{{ url('/login') }}">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>
                                Login
                            </span>
                        </a>
                        <a href="{{ url('/register') }}">
                            <i class="fa fa-vcard" aria-hidden="true"></i>
                            <span>
                                Registor
                            </span>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>
</header>
