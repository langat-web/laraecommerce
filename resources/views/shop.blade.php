@extends('maindesign')

@section('shop')
    <div class="container">
        <div class="heading_container heading_center">
            <h2>
                Latest Products
            </h2>
        </div>


        <div class="row">
            @foreach ($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <a href="{{ route('product_details', $product->id) }}">

                            <div class="img-box">
                                <img style="width: 200px;" src="{{ asset('products/' . $product->product_image) }}" alt="">
                            </div>

                            <div class="detail-box">
                                <h6>{{ $product->product_tittle }}</h6>
                                <h6>
                                    Price
                                    <span>${{ $product->product_prices }}</span>
                                </h6>
                            </div>

                            <div class="new">
                                <span>New</span>
                            </div>

                        </a>
                        <!-- Add to Cart Button -->
                        <div style="display: flex; justify-content: space-between;">
                            <a href="{{route('add_to_cart', $product->id)}}"
                                style="background: #72a5d8ff; padding: 12px; border-radius: 12px;">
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
            @endforeach
        </div>
        <div class="btn-box">
            <a href="{{ route('viewallproducts') }}">
                View All Products
            </a>
        </div>
    </div>


@endsection