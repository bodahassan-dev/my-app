@include('Front-End.navbar')
@include('Front-End.header')

<section class="section-padding-100">
    <div class="container" style="max-width:500px;">
        <h3>Login</h3>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-dark">Login</button>
        </form>

        <p style="margin-top:20px;">No account? <a href="/register">Register</a></p>
    </div>
</section>

@include('Front-End.footer')