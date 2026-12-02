@extends('layouts.app')
@section('title','Order '.$order->order_number)
@section('content')
<section class="content-page"><span class="eyebrow">ORDER DETAILS</span><h1>{{ $order->order_number }}</h1><p>Status: <b>{{ ucfirst($order->status) }}</b></p><div class="table-wrap"><table><thead><tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>৳{{ number_format($item->unit_price,2) }}</td><td>৳{{ number_format($item->line_total,2) }}</td></tr>@endforeach</tbody></table></div><div class="order-total">Total: ৳{{ number_format($order->total,2) }}</div><p>{{ $order->shipping_address }}</p><a href="{{ route('account') }}">← Back to account</a></section>
@endsection
