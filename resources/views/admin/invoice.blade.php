<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 2px solid #eee;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .details {
            margin: 20px 0;
        }

        .details p {
            font-size: 16px;
            margin: 8px 0;
        }

        .highlight {
            font-weight: bold;
            color: #27ae60;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <h2>Order Invoice</h2>
        <div class="details">
            <p><span class="highlight">Customer Name:</span> {{ $data->user->name }}</p>
            <p><span class="highlight">Address:</span> {{ $data->receiver_address }}</p>
            <p><span class="highlight">Phone:</span> {{ $data->receiver_phone }}</p>
            <p><span class="highlight">Product:</span> {{ $data->product->product_tittle }}</p>
            <p><span class="highlight">Price:</span> KES {{ $data->product->product_prices }}</p>
            <p><span class="highlight">Mpesa Receipt:</span> {{ $data->mpesa_receipt ?? 'N/A' }}</p>
        </div>
        <div class="footer">
            Thank you for shopping with us!
            <br>Generated on {{ now()->format('d M Y, H:i') }}
        </div>
    </div>
</body>

</html>