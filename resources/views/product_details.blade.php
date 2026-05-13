@extends('maindesign')
<base href="/public">
@section('product_details')

    @if (session('cart_message'))
        <div
            style="border: 1px; solid blue; color: gold; border-radius: 4px rounded; padding: 10px; background-color: green;
                                                                                                                                                                                                                                                                                                                                                                        margin-bottom: 10px;">
            {{ session('cart_message') }}
        </div>

    @endif

    <div style="max-width: 1000px; margin: 0 auto; padding: 20px;">

        <a href="{{ route('index') }}"
            style="font-size: 20px; font-weight: bold; display: inline-block; margin-bottom: 20px; color: #2a5885; text-decoration: none;">
            &larr; Back to Products
        </a>

        <!-- Product Details Section -->
        <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

            <div style="display: flex; flex-wrap: wrap;">

                <!-- Product Image -->
                <div style="flex: 1; min-width: 300px;">
                    <img src="{{ asset('products/' . $product->product_image) }}" style="width: 100%;">
                </div>

                <!-- Product Info -->
                <div style="flex: 1; padding: 20px;">

                    <h2>{{$product->product_tittle}}</h2>

                    <p style="color: #777;">Category: {{$product->product_category}}</p>

                    <h3 style="color: #2a5885;">${{$product->product_prices}}</h3>

                    <p style="line-height: 1.6;">
                        {{$product->product_description}}
                    </p>

                    <!-- Add to Cart Button -->
                    <a href="{{ route('add_to_cart', $product->id) }}"
                        style="background: #2a5885; color: white; border: none; padding: 12px 25px; font-size: 16px; border-radius: 4px; cursor: pointer;">
                        Add to Cart
                    </a>
                    <!-- Pay with M-Pesa -->
                    <form action="{{ route('mpesa.stkpush') }}" method="POST" style="margin-top: 15px;">
                        @csrf
                        <!-- Pass product price -->
                        <input type="hidden" name="amount" value="{{ $product->product_prices }}">
                        <!-- Pass product ID for reference -->
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <!-- Ask user for phone -->
                        <input style="width: 70%;" type="text" name="phone" placeholder="M-Pesa number"
                            pattern="2547[0-9]{8}" required><br>
                        <button type="submit" class="btn btn-success">Pay now with M-Pesa</button>
                    </form>


                </div>

            </div>

        </div>

        <!-- Comments Section -->
        <div
            style="margin-top: 30px; background: white; border-radius: 8px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

            <h2 style="margin: 0 0 20px; color: #333;">Reviews</h2>

            <!-- Comment Form -->
            <form>
                <textarea placeholder="Write your review..." style="width: 100%; height: 80px; padding: 10px;"></textarea>
                <br><br>
                <button style="padding: 10px 20px; font-size: 14px; border-radius: 4px; cursor: pointer;">
                    Submit Review
                </button>
            </form>

            <!-- Existing Comments -->
            <div>

                <div style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <h4 style="margin: 0 0 5px; color: #333;">John D.</h4>
                    <p style="margin: 0 0 5px; color: #555;">
                        These headphones are amazing! The noise cancellation works perfectly on my commute.
                    </p>
                    <small style="color: #999;">Posted on December 3, 2022</small>
                </div>

                <div style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <h4 style="margin: 0 0 5px; color: #333;">Sarah M.</h4>
                    <p style="margin: 0 0 5px; color: #555;">
                        Great sound quality and very comfortable for long listening sessions.
                    </p>
                    <small style="color: #999;">Posted on December 5, 2022</small>
                </div>

            </div>

        </div>

    </div>
@endsection