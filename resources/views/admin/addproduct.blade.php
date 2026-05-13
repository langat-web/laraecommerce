@extends('admin.maindesign')

@section('add_product')

    @if (session('product_message'))
        <div style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: green;
                                                                                        margin-bottom: 10px;">
            {{ session('product_message') }}
        </div>

    @endif
    <div style="margin-left: 400px" class="container-fluid">
        <form action="{{route('admin.postaddproduct')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="product_tittle" placeholder="Enter the product tittle here!"><br><br>
            <textarea name="product_description"
                style="width: 300px; height: 200px;">Product Description!...</textarea><br><br>
            <input type="number" name="product_quantity" placeholder="Enter the product quantity here!"><br><br>
            <input type="number" name="product_price" placeholder="Enter the product price here!"><br><br>
            <input type="file" name="product_image"><br><br>
            <select name="product_category">
                @foreach ($categories as $category)

                    <option value="{{ $category->category }}">{{ $category->category }}</option>
                @endforeach
            </select> <label style="color: gold">Select category here!</label><br><br>
            <input type="submit" name="submit" value="Add product">
        </form>
    </div>
@endsection