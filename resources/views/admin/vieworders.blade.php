@extends('admin.maindesign')

@section('view_orders')


    @if(session('success'))
        <div style="background-color:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border:1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Customer name</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Address</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Phone</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Product</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">price</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">product Image</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Status</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">PDF</th>
                <th style="padding: 12px; text-align: left; border-bottom: 1px solid #ddd;">Mpesa Receipt</th>




            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;">{{ $order->user->name }}</td>
                    <td style="padding: 12px;">{{ $order->receiver_address }}</td>
                    <td style="padding: 12px;">{{ $order->receiver_phone}}</td>
                    <td style="padding: 12px;">{{ $order->product->product_tittle }}</td>
                    <td style="padding: 12px;">{{ $order->product->product_prices }}</td>
                    <td style="padding: 12px;">
                        <img style="width: 150px; height: ;" src="{{ asset('products/' . $order->product->product_image) }}"
                            alt="">
                    </td>
                    <td style="padding: 12px;">
                        <form action="{{ Route('admin.change_status', $order->id) }}" method="post">
                            @csrf
                            <select name="status">
                                <option value="{{ $order->status }}">{{ $order->status }}</option>
                                <option value="Paid">Paid</option>
                                <option value="Delivered">Delivered</option>
                                <option value="pending">pending</option>
                            </select>

                            <input type="submit" name="submit" value="submit" onclick="return confirm('Are you sure?')">
                        </form>

                    </td>
                    <td style="padding: 12px;">
                        <a href="{{ route('admin.downloadpdf', $order->id) }}" class="btn btn-primary">Download PDF</a>
                    </td>
                    <td style="padding: 12px; font-weight: bold; color: #27ae60;">
                        {{ $order->mpesa_receipt ?? 'N/A' }}
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

@endsection