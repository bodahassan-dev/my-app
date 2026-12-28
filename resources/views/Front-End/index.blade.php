@include('Front-End.navbar')
@include('Front-End.header')
<section id="hero" style="background-image: url('{{ asset('img/hero4.png') }}'); background-size: cover; background-position: center; min-height: 75vh; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; padding: 0 80px;">

    <h4>Trade-in-offer</h4>
    <h2>Super value deals</h2>
    <h1>On all products</h1>
    <p>Save more with coupons & up to 70% off!</p>
    <button>Shop Now!</button>

</section>

<!-- End Hero -->

<!-- start Feature-->
<section id="feature" class="section-p1">
    <div class="fe-1">
        <img src="img/features/f1.png" alt="">
        <h6>Free Shipping</h6>
    </div>
    <div class="fe-1">
        <img src="img/features/f2.png" alt="">
        <h6>Online Order</h6>
    </div>
    <div class="fe-1">
        <img src="img/features/f3.png" alt="">
        <h6>Save Money</h6>
    </div>
    <div class="fe-1">
        <img src="img/features/f4.png" alt="">
        <h6>Promitions</h6>
    </div>
    <div class="fe-1">
        <img src="img/features/f5.png" alt="">
        <h6>Happy Sell</h6>
    </div>
    <div class="fe-1">
        <img src="img/features/f6.png" alt="">
        <h6>F7/24 Support</h6>
    </div>
</section>
<!-- End Feature-->

<!-- Start New Arrival or productCard Features -->

         <section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Modern Design</p>
    <div class="pro-container">
        @foreach (\App\Models\Product::all() as $p)
        <div class="pro" onclick="window.location.href='/p/{{ $p->slug }}'" style="cursor: pointer;">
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
            <a href="/p/{{ $p->slug }}"><i class="fas fa-shopping-cart cart"></i></a>
        </div>
        @endforeach
    </div>
</section>
<section id="sm-bannar" class="section-p1">
    <div class="bannar-box">
        <h4>Crazy Deals</h4>
        <h2>buy 1 get 1 Free</h2>
        <span>The best classic dress is on sale from cara</span>
        <button class="white">Learn More</button>
    </div>
    <div class="bannar-box bannar-box2">
        <h4>Spring/Summer</h4>
        <h2>buy 1 get 1 Free</h2>
        <span>The best classic dress is on sale from cara</span>
        <button class="white">Learn More</button>
    </div>

</section>

<section id="bannar3" class="section-p1">
    <div class="bannar-box">
        <h2>SEASONAL SALE</h2>
        <h3>Winter Collection - 50% off</h3>
    </div>
    <div class="bannar-box bannar-box2">
        <h2>SEASONAL SALE</h2>
        <h3>Winter Collection - 50% off</h3>
    </div>
    <div class="bannar-box bannar-box3">
        <h2>SEASONAL SALE</h2>
        <h3>Winter Collection - 50% off</h3>
    </div>
</section>

<section id="newsletter" class="section-p1 section-m1">
    <div class="newstext">
        <h4>Sign Up For Newletters</h4>
        <p>Get E-mail Updates about our latest shop and <span class="text-warning">Special Offers.</span></p>
    </div>
    <div class="form">
        <input type="text" placeholder="Enter Your E-mail...">
        <button class="normal">Sign Up</button>
    </div>
</section>




@include('Front-End.footer')

