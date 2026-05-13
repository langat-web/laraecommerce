<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\productcart;
use App\Models\Order;


class UserController extends Controller
{
    public function index()
    {
        if (Auth::check() && (Auth::user()->user_type == "user")) {
            return view('dashboard');
        } else if (Auth::check() && Auth::user()->user_type == "admin") {
            return view('admin.dashboard');
        }

    }
    public function home()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::latest()->take(2)->get();
        return view('index', compact('products', 'count'));
    }
    public function Shop()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('shop', compact('products', 'count'));
    }
    public function Why()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('why', compact('products', 'count'));
    }
    public function Testimonial()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('testimonial', compact('products', 'count'));
    }
    public function Contact()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('contact', compact('products', 'count'));
    }

    public function searchProduct(Request $request)
    {
        $search = $request->search;

        $products = Product::where('product_tittle', 'LIKE', "%{$search}%")
            ->orWhere('product_description', 'LIKE', "%{$search}%")
            ->orWhere('product_category', 'LIKE', "%{$search}%")
            ->paginate(10); // show 10 per page
        if (auth()->check()) {
            $count = ProductCart::where('user_id', auth()->id())->count();
        } else {
            $count = 0; // or '' if you prefer empty
        }

        return view('index', compact('products', 'count'));
    }


    public function productDetails($id)
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $product = Product::findOrFail($id);
        return view('product_details', compact('product', 'count'));
    }
    public function allproducts()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
        } else {
            $count = '';
        }
        $products = Product::all();
        return view('allproducts', compact('products', 'count'));
    }
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $product_cart = new productcart();
        $product_cart->user_id = Auth::id();
        $product_cart->product_id = $product->id;

        $product_cart->save();
        return redirect()->back()->with('cart_message', 'product added to cart successfully!');
    }
    public function cartProducts()
    {
        if (Auth::check()) {
            $count = productcart::where('user_id', Auth::id())->count();
            $cart = productcart::where('user_id', Auth::id())->get();
        } else {
            $count = '';
        }
        return view('viewcartproduct', compact('count', 'cart'));
    }
    public function removecartProduct($id)
    {
        $cart_product = productcart::findOrFail($id);
        $cart_product->delete();
        return redirect()->back()->with('removecartproduct_message', 'product removed from cart successfully!');
    }
    public function confirmorder(Request $request)
    {
        $cart_product_id = productcart::where('user_id', Auth::id())->get();
        $address = $request->receiver_address;
        $phone = $request->receiver_phone;
        foreach ($cart_product_id as $cart_product) {
            $order = new Order();

            $order->receiver_address = $address;
            $order->receiver_phone = $phone;
            $order->user_id = Auth::id();
            $order->product_id = $cart_product->product_id;
            $order->save();
        }
        $cart = productcart::where('user_id', Auth::id())->get();
        foreach ($cart as $cart) {
            $cart_id = productcart::findOrFail($cart->id);
            $cart_id->delete();
        }

        return redirect()->back()->with('confirm_order', 'Order confirmed successfully');
    }
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return view('viewmyorders', compact('orders'));
    }
}