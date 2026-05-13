@extends('admin.maindesign')

<base href="/public">
@section('update_product')

    @if (session('updateproduct_message'))
        <div
            style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: green;
                                                                                                                                                                                                                                                                margin-bottom: 10px;">
            {{ session('updateproduct_message') }}
        </div>

    @endif
    <div style="margin-left: 400px" class="container-fluid">
        <form action="{{route('admin.postupdateproduct', $product->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="product_tittle" value="{{ $product->product_tittle }}"><br><br>
            <textarea name="product_description"
                style="width: 300px; height: 200px;">{{ $product->product_description }}</textarea><br><br>
            <input type="number" name="product_quantity" value="{{ $product->product_quantity}}"><br><br>
            <input type="number" name="product_price" value="{{ $product->product_prices}}"><br><br>
            <img style="width: 100px;" src="{{ asset('products/' . $product->product_image) }}" alt=""><label>Old
                image</label><br><br>
            <input type="file" name="product_image"><label>Add new image here!</label><br><br>

            <select name="product_category">

                <option value="{{ $product->product_category }}">
                    {{ $product->product_category }}
                </option>

                @foreach ($categories as $category)
                    <option value="{{ $category->category }}">{{ $category->category }}</option>
                @endforeach
            </select> <label style="color: gold">Select category here!</label><br><br>
            <input type="submit" name="submit" value="update product">
        </form>
    </div>
@endsection