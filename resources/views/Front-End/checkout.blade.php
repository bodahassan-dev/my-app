@include('Front-End.navbar')
@include('Front-End.header')

<section class="section-padding-100">
    <div class="container">
        <h3>Checkout</h3>

        <div class="row">
            <div class="col-md-6">
                <form action="/checkout" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
                        @error('customer_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
            <label>Coupon Code</label>
            <input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code') }}" placeholder="Have a coupon? Enter it here">
            @error('coupon_code') <small class="text-danger">{{ $message }}</small> @enderror
            @if (session('error')) <small class="text-danger d-block">{{ session('error') }}</small> @endif
          </div>
                    <div class="form-group">
            <label>Payment Method</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment_method" value="cod" id="pay-cod" checked>
              <label class="form-check-label" for="pay-cod">Cash on Delivery</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment_method" value="card" id="pay-card" disabled>
              <label class="form-check-label" for="pay-card">Card (coming soon)</label>
            </div>
          </div>

                    <button type="submit" class="btn btn-dark">Place Order</button>
                </form>
            </div>

            <div class="col-md-6">
                <h5>Your Order</h5>
                <table class="table">
                    @foreach($cart as $item)
                        <tr>
                            <td>{{ $item['name'] }} × {{ $item['qty'] }}</td>
                            <td>${{ $item['price'] * $item['qty'] }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <th>Total</th>
                        <th>${{ collect($cart)->sum(fn($i) => $i['price'] * $i['qty']) }}</th>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</section>

@include('Front-End.footer')