<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use App\Models\Product;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function addcategory()
    {
        return view('admin.addcategory');
    }
    public function postaddcategory(Request $request)
    {
        $category = new category();
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('category_message', 'category added successfully!');
    }
    public function viewcategory()
    {
        $categories = category::all();
        return view('admin.viewcategory', compact('categories'));
    }
    public function deletecategory($id)
    {
        $category = category::findOrFail($id);

        $category->delete();

        return redirect()->back()->with('deletecategory_message', 'Deleted successfully!');
    }
    public function updatecategory($id)
    {
        $category = category::findOrFail($id);

        $category->update();

        return view('admin.updatecategory', compact('category'));
    }
    public function postupdatecategory(Request $request, $id)
    {
        $category = category::findOrFail($id);

        $category->category = $request->category;

        $category->save();

        return redirect()->back()->with('category_updated_message', 'category updated successfully');

    }
    public function addproduct()
    {
        $categories = category::all();
        return view('admin.addproduct', compact('categories'));
    }
    public function postaddproduct(Request $request)
    {
        $product = new Product();
        $product->product_tittle = $request->product_tittle;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_prices = $request->product_price;

        $image = $request->product_image;
        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $product->product_image = $imagename;

        }
        $product->product_category = $request->product_category;
        $product->save();

        if ($image && $product->save()) {
            $request->product_image->move('products', $imagename);
        }
        return redirect()->back()->with('product_message', 'product added successfully!');
    }
    public function viewproduct()
    {
        $products = Product::paginate(2);
        return view('admin.viewproduct', compact('products'));
    }
    public function deleteproduct($id)
    {
        $product = product::findOrFail($id);

        $image_path = public_path('products/' . $product->product_image);

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        $product->delete();

        return redirect()->back()->with('deleteproduct_message', 'product Deleted successfully!');
    }
    public function updateproduct($id)
    {
        $product = product::findOrFail($id);
        $categories = category::all();
        return view('admin.updateproduct', compact('product', 'categories'));
    }
    public function postupdateproduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->product_tittle = $request->product_tittle;
        $product->product_description = $request->product_description;
        $product->product_quantity = $request->product_quantity;
        $product->product_prices = $request->product_price;

        $image = $request->product_image;
        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $product->product_image = $imagename;

        }
        $product->product_category = $request->product_category;
        $product->save();

        if ($image && $product->save()) {
            $request->product_image->move('products', $imagename);
        }
        return redirect()->back()->with('updateproduct_message', 'product added successfully!');
    }
    public function searchproduct(Request $request)
    {
        $products = Product::where('product_tittle', 'LIKE', '%' . $request->search . '%')
            ->orwhere('product_description', 'LIKE', '%' . $request->search . '%')
            ->orwhere('product_category', 'LIKE', '%' . $request->search . '%')
            ->paginate(2);

        return view('admin.viewproduct', compact('products'));
    }
    public function viewOrder()
    {
        $orders = Order::all();
        return view('admin.vieworders', compact('orders'));
    }
    public function changeStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back();
    }
    public function downloadPDF($id)
    {
        $data = Order::findOrFail($id);
        $pdf = Pdf::loadView('admin.invoice', compact('data'));
        return $pdf->download('invoice.pdf');
    }
}