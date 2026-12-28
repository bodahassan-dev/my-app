@include('Front-End.navbar')
@include('Front-End.header')

<section id="page-header">
    <h2>#stayhome</h2>
    <p>Save more with coupons & up to 70% off!</p>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Modern Design</p>
    <form action="/shop" method="GET" style="margin-bottom:30px;">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products...">
    <button type="submit">Search</button>
</form>
    <div class="pro-container">

        @foreach($products as $p)
        <div class="pro">
            <img src="{{ asset('storage/products/'.$p->image) }}" alt="{{ $p->name }}">
            <div class="des">
                <span>{{ $p->brand }}</span>
                <h5>{{ $p->name }}</h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>${{ $p->price }}</h4>
            </div>
@if($p->stock > 0)
                    <a href="/p/{{ $p->slug }}"><i class="fas fa-shopping-cart"></i></a>
                @else
                    <span style="color:red;font-weight:bold;">Sold out</span>
                @endif
        </div>
        @endforeach

    </div>
    @if($products->isEmpty())
    <p>No products found.</p>
@endif
</section>
@include('Front-End.footer')




