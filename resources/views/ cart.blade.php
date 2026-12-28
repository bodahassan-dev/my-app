@include('Front-End.navbar')
@include('Front-End.header')

<section id="page-header">
    <h2>#cart</h2>
    <p>Your shopping cart</p>
</section>

<section id="cart" class="section-p1">
    @if (count($cart) == 0)
        <p>Your cart is empty.</p>
    @else
        <table width="100%">
            <thead>
                <tr>
                    <td>Product</td>
                    <td>Price</td>
                    <td>Qty</td>
                    <td>Total</td>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($cart as $id => $item)
                    @php $line = $item['price'] * $item['qty']; $total += $line; @endphp
                    <tr>
                        <td>
                            <img src="{{ asset(storage/products/'.$item['image']) }}" width="70" alt="">
                            {{ $item['name'] }}
                        </td>
                        <td>${{ $item['price'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>${{ $line }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h4 style="text-align:right;">Total: ${{ $total }}</h4>
    @endif
</section>

@include('Front-End.footer')