<!DOCTYPE html>
<html>
  <head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('admin.basic.css')
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                    <h2 class="h5 no-margin-bottom">My Profile</h2>
                </div>
            </div>
            <div class="container-fluid">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('admin/dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ul>
            </div>
            <main>
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                        <div class="max-w">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
