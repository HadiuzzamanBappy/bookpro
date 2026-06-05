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
      <div class="page-content">
        @include('admin.basic.body')
      </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
