@include('Front-End.header')
@include('Front-End.navbar')

@php
    $product = $product ?? null;
    $img   = $product ? $product->image : request('img', 'f1.jpg');
    $name  = $product ? $product->name : request('name', 'Cartoon Astronaut T-Shirt');
    $brand = $product ? $product->brand : request('brand', 'adidas');
    $price = $product ? $product->price : request('price', '78');
@endphp

<section id="prodetails" class="section-p1" style="display: flex; gap: 40px; flex-wrap: wrap; align-items: flex-start;">
    <div class="single-pro-image" style="flex: 1; min-width: 300px;">
        <img src="{{ asset('storage/products/'.$img) }}" style="width: 100%; max-width: 450px;" id="MainImg" alt="">
    </div>

    <div class="single-pro-details" style="flex: 1; min-width: 280px;">
        <h6>Home / {{ $brand }}</h6>
        <h4>{{ $name }}</h4>
        <h2>${{ $price }}</h2>
        <select>
            <option>Select Size</option>
            <option>XL</option>
            <option>XXL</option>
            <option>Small</option>
            <option>Large</option>
        </select>
        <input type="number" value="1">
        @if ($product)
    <form method="POST" action="{{ route('cart.add', $product->id) }}" style="display: inline;">
        @csrf
        <button type="submit" class="normal">Add To Cart</button>
    </form>
@else
    <button class="normal">Add To Cart</button>
@endif
        <h4>Product Details</h4>
        <span>The Gildan Ultra Cotton T-shirt is made from a substantial 6.0 oz. per sq. yd. fabric constructed from 100% cotton, this classic fit preshrunk jersey knit provides unmatched comfort with each wear.</span>
    </div>
</section>

@include('Front-End.footer')