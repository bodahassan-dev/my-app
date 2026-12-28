@include('Front-End.navbar')
@include('Front-End.header')

<section class="section-padding-100">
    <div class="container">
        <h3>Shopping Cart</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
@if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(empty($cart))
            <p>Your cart is empty.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>${{ $item['price'] }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>${{ $item['price'] * $item['qty'] }}</td>
                            <td><a href="/cart/remove/{{ $id }}">Remove</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4>Total: ${{ collect($cart)->sum(fn($item) => $item['price'] * $item['qty']) }}</h4>

            <a href="/checkout" class="btn btn-dark mt-3">Proceed to Checkout</a>
        @endif
    </div>
</section>

@include('Front-End.footer')