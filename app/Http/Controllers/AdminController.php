<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

use App\Models\Product;

use App\Models\Order;

class AdminController extends Controller
{
    // Create Category
    public function add_category(Request $request){
        $category = new Category;

        $category->category_name = $request->category;
        $category->save();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->success('Your category has been added.');
        return redirect()->back();
    }

    // Read Category
    public function view_category(){
        $data = Category::all();
        return view('admin.category',compact('data'));
    }

    // Update Category
    public function update_category(Request $request, $id){
        $newName = $request->query('newName');

        $category = Category::find($id);

        if ($category) {
            $category->category_name = $newName;
            $category->save();

            toastr()
                ->closeOnHover(true)
                ->closeDuration(10)
                ->positionClass('toast-bottom-left')
                ->preventDuplicates(true)
                ->success('Your category has been updated.');

            return redirect()->back();
        }
    }

    // Delete Category
    public function delete_category(Request $request,$id){
        $data = Category::find($id);

        $data->delete();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your category has been deleted.');

        return redirect()->back();
    }

    // Create Product
    public function add_product(){
        $category = Category::all();

        return view('admin.product.add_product',compact('category'));
    }
    public function upload_product(Request $request){
        $data = new Product;

        $data->title = $request->title;
        $data->author = $request->author;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->quantity = $request->quantity;
        $data->category = $request->category;

        $image = $request->image;
        if($image){
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('products',$imageName);
            $data->image = $imageName;
        }

        $data->save();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your product has been added.');

        return redirect()->back();
    }

    // Read Product
    public function view_product(){
        $products = Product::paginate(2);

        return view('admin.product.view_product',compact('products'));
    }

    // Update Product
    public function edit_product(Request $request,$id){
        $product = Product::find($id);
        $category = Category::all();

        return view('admin.product.edit_product',compact('product','category'));
    }
    public function update_product(Request $request,$id){
        $product = Product::find($id);

        $product->title = $request->title;
        $product->author = $request->author;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category = $request->category;

        $image = $request->image;
        $oldImage = $product->image;
        if($image){
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('products',$imageName);

            if($oldImage){
                $old_image_path = public_path('products/'.$product->image);
                if(file_exists($old_image_path)){
                    unlink($old_image_path);
                }
            }

            $product->image = $imageName;
        }

        $product->save();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your product has been updated.');

        return redirect('/view_product');
    }

    // Delete Product
    public function delete_product(Request $request,$id){
        $data = Product::find($id);

        $image = $data->image;
        if($image){
            $image_path = public_path('products/'.$data->image);
            if(file_exists($image_path)){
                unlink($image_path);
            }
        }

        $data->delete();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your category has been deleted.');

        return redirect()->back();
    }

    public function search_product(Request $request){
        $search = $request->search;

        $products = Product::where('title','LIKE','%'.$search.'%')->orWhere('category','LIKE','%'.$search.'%')->paginate(3);

        return view('admin.view_product',compact('products'));
    }

    // Read Order
    public function view_order(){
        $order = Order::all();

        return view('admin.view_order',compact('order'));
    }

    public function update_order_status(Request $request, $id, $status){
        $order = Order::find($id);
        $order->status = $status;
        $order->save();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your order has been updated.');

        return redirect()->back();
    }
}
