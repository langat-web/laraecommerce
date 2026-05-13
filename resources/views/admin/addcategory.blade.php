@extends('admin.maindesign')

@section('add_category')

    @if (session('category_message'))
        <div style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: blue;
                    margin-bottom: 10px;">
            {{ session('category_message') }}
        </div>

    @endif
    <div class="container-fluid">
        <form action="{{route('admin.postaddcategory')}}" method="POST">
            @csrf
            <input type="text" name="category" placeholder="Enter category name">
            <input type="submit" name="submit" value="Add category">
        </form>
    </div>
@endsection