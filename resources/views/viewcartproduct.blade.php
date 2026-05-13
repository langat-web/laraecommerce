@extends('maindesign')

@section('viewcart_products')
    @if (session('removecartproduct_message'))
        <div
            style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: green;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                margin-bottom: 10px;">
            {{ session('removecartproduct_message') }}
        </div>

    @endif
    <div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
        <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">product tittle</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">product prices</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">product image</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Action</th>

                </tr>
            </thead>
            <tbody>
                @php
                    $price = 0;
                @endphp
                @foreach ($cart as $cart_product)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px;">{{ $cart_product->product->product_tittle }}</td>
                        <td style="padding: 12px;">${{ $cart_product->product->product_prices }}</td>
                        <td style="padding: 12px;">
                            <img style="width: 150px; height: ;"
                                src="{{ asset('products/' . $cart_product->product->product_image) }}" alt="">
                        </td>
                        <td style="padding: 12px;"><a style="padding: 10px; background-color: red; color: white; "
                                href="{{ route('removecartproduct', $cart_product->id) }}">Remove</a></td>
                    </tr>
                    @php
                        $price = $price + $cart_product->product->product_prices;
                    @endphp
                @endforeach
                <tr style="border-bottom: 1px solid #ddd; background-color: white; color: blue;">
                    <td style="padding: 12px;">Total Price</td>
                    <td style="padding: 12px;">= ${{ $price }}</td>

                </tr>
            </tbody>
        </table><br>
        @if (session('confirm_order'))
            <div
                style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: green;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        margin-bottom: 10px;">
                {{ session('confirm_order') }}
            </div>

        @endif
        <form style="margin: top 20px;;" action="{{ route('confirm_order') }}" method="post">
            @csrf
            <input type="text" name="receiver_address" id="" placeholder="Enter your address" required><br><br>
            <input type="text" name="receiver_phone" id="" placeholder="Enter your phone Number" required><br><br>
            <input class="btn btn-primary" type="submit" name="submit" value="Confirm Order">
        </form>




        <!-- Pay with M-Pesa for the whole cart -->
        <form action="{{ route('mpesa.stkpush') }}" method="POST" style="margin-top: 15px;">
            @csrf
            <!-- Pass total price -->
            <input type="hidden" name="amount" value="{{ $price }}">
            <!-- Pass all product IDs -->
            @foreach ($cart as $cart_product)
                <input type="hidden" name="product_id" value="{{ $cart_product->product->id }}">
            @endforeach
            <!-- Ask user for phone -->
            <input style="width:70%;" type="text" name="phone" placeholder="M-Pesa number" pattern="2547[0-9]{8}"
                required><br>
            <button type="submit" class="btn btn-success">Pay now ${{ $price }} with M-Pesa</button>
        </form>





    </div>

@endsection