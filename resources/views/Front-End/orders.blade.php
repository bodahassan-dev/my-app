@include('Front-End.navbar')
@include('Front-End.header')

<section class="section-padding-100">
    <div class="container">
        <h3>My Orders</h3>

        @if($orders->isEmpty())
            <p>You have no orders yet.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                @foreach($order->items as $item)
                                    <div>{{ $item->product_name }} × {{ $item->qty }}</div>
                                @endforeach
                            </td>
                            <td>${{ $order->total }}
                @if($order->discount > 0)
                  <div><small class="text-success">Discount applied: -${{ $order->discount }}@if($order->coupon_code) ({{ $order->coupon_code }})@endif</small></div>
                @endif
              </td>
                            <td>
                                <form action="/my-orders/{{ $order->id }}/cancel" method="POST">
                                    @csrf
                                    <button type="submit">Delete Order</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</section>

@include('Front-End.footer')