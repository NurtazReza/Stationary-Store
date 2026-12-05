@extends('layouts.app')
@section('title','Order '.$order->order_number)
@section('content')

<section class="content-page">
    <span class="eyebrow" style="font-size: 11px;">ORDER DETAILS</span>

    <h1 style="font-size: 28px;">Order ID: {{ $order->order_number }}</h1>

    <p>Status: <b>{{ ucfirst($order->status) }}</b></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="font-size: 13px;">Product</th>
                    <th style="font-size: 13px;">Qty</th>
                    <th style="font-size: 13px;">Unit price</th>
                    <th style="font-size: 13px;">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>৳{{ number_format($item->unit_price,2) }}</td>
                    <td>৳{{ number_format($item->line_total,2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="order-total">
        Total: ৳{{ number_format($order->total,2) }}
    </div>

    <p style="margin-top: 30px; margin-bottom: 45px;">
        <b>Address:</b> {{ $order->shipping_address }}
    </p>

    <a href="{{ route('account') }}" class="btn btn-dark" style="font-size: 15px;">
        ← Back to Account
    </a>

</section>

<<<<<<< HEAD
@endsection
=======
@endsection
>>>>>>> 83f87c4 (Add Laravel vendor dependencies)
