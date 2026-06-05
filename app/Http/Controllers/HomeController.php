<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use App\Models\Order;

class HomeController extends Controller
{
    public function admin_home(){
        return view('admin.index');
    }
    public function home(){
        $product = Product::all();
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }
        return view('home.index',compact('product','count'));
    }

    public function shop(){
        $product = Product::all();
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }
        return view('home.shop',compact('product','count'));
    }

    public function contact_us(){
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }
        return view('home.contact_us',compact('count'));
    }

    public function why_us(){
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }
        return view('home.why_us',compact('count'));
    }

    public function testimonial(){
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }
        return view('home.testimonial',compact('count'));
    }

    public function login_home(){
        $product = Product::all();
        $user =  Auth::user();

        $count = Cart::where('user_id',$user->id)->count();
        return view('home.index',compact('product','count'));
    }

    public function product_details(Request $request,$id){
        $product = Product::find($id);
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
        }
        else{
            $count = "";
        }

        return view('home.product_details',compact('product','count'));
    }

    public function add_cart($id){
        $product_id = $id;

        $user = Auth::user();
        $user_id = $user->id;

        $cart = new Cart;

        $cart->user_id = $user_id;
        $cart->product_id = $product_id;

        $cart->save();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-top-center')
            ->preventDuplicates(true)
            ->success('Your category has been updated.');

        return redirect()->back();
    }

    public function view_cart(){
        if(Auth::id()){
            $user =  Auth::user();

            $count = Cart::where('user_id',$user->id)->count();
            $cart = Cart::where('user_id',$user->id)->get();
        }
        else{
            $count = "";
        }

        return view('home.view_cart',compact('count','cart'));
    }

    public function delete_product_cart(Request $request,$id){
        $data = Cart::find($id);

        $data->delete();

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->success('Your cart item has been deleted.');

        return redirect()->back();
    }

    public function confirm_order(Request $request){
        $name = $request -> name;
        $address = $request -> address;
        $phone = $request -> phone;

        $user_id = Auth::user()->id;
        $carts = Cart::where('user_id',$user_id)->get();

        foreach($carts as $cart){
            $order = new Order;

            $order->name = $name;
            $order->rec_address = $address;
            $order->phone = $phone;
            $order->user_id = $user_id;
            $order->product_id = $cart->product_id;

            $order->save();
        }

        $cart_remove = Cart::where('user_id',$user_id)->get();
        foreach($cart_remove as $remove){
            $data = Cart::find($remove->id);
            $data->delete();
        }

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->success('Your order has been Placed.');

        return redirect()->back();
    }
}
