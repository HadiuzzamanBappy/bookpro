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
        <div class="page-content category-page">
            <div class="page-header no-margin-bottom">
                <div class="container-fluid">
                    <h2 class="h5 no-margin-bottom">Category</h2>
                    <form class="form-inline" action="{{url('add_category')}}" method="post">
                        @csrf
                        <div class="form-group">
                          <input type="text" name="category" placeholder="Create new category" class="mr-sm-3 form-control form-control">
                        </div>
                        <div class="form-group">
                          <input type="submit" value="Add Category" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
            <div class="category-list padding-top-sm">
              <ul class="list">
                @foreach($data as $data)

                <li class="border rounded">{{$data->category_name}}
                  <div class="cta-action">
                      <a class="btn btn-outline-warning btn-sm"
                      onclick="updateConfirmation(event, '{{ $data->id }}', '{{ $data->category_name }}')">Edit</a>
                      <a class="btn btn-outline-danger btn-sm"
                      onclick="deleteConfirmation(event)"
                      href="{{url('delete_category',$data->id)}}">Delete</a>
                  </div>
                </li>

                @endforeach
              </ul>
          </div>
        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.basic.js')
  </body>
</html>
