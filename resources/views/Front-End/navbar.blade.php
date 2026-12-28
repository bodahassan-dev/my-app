<section id="header">
    <a href="/">
        <img src="/img/logo.png" alt="homeLogo">
    </a>

    <div>
        <ul id="navbar">
            <li class="active"><a href="/">{{ __("Home") }}</a></li>
        <li class="link"><a href="/shop">{{ __("Shop") }}</a></li>
        <li class="link"><a href="blog.html">{{ __("Blog") }}</a></li>
        <li class="link"><a href="about/">{{ __("About") }}</a></li>
        <li class="link"><a href="contact/">{{ __("Contact") }}</a></li>
        <li class="link"><a href="/register">{{ __("Signup") }}</a></li>

        @auth
            <li class="link"><a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
            <form id="logout-form" action="/logout" method="POST" style="display:none;">@csrf</form>
            <li class="link"><a href="/my-orders">{{ __("My Orders") }}</a></li>
        @else
            <li class="link"><a href="/login">{{ __("Login") }}</a></li>
        @endauth
        <li class="link"><a href="lang/en">English</a></li>
            </li>
            <li class="link">
                <a href="lang/ar">Arabic</a>
            </li>

         <li class="link">
    <a href="/admin">{{ __("Admin") }}</a>
</li>


            <li class="link">
                <a id="lg-cart"href="/cart">
                    <i class="fas fa-shopping-cart"></i>
                </a>
            </li>
            <a href="#" id="close"><i class="fas fa-times"></i> </a>
        </ul>

    </div>

    <div id="mobile">
        <a href="cart.html">
            <i class="fas fa-shopping-cart"></i>
        </a>
        <a href="#" id="bar"> <i class="fas fa-outdent"></i> </a>
    </div>
</section>