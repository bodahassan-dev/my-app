
<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

Route::get('/', [UserController::class, 'index']);
Route::get('/shop', function () {
    $search = request('search');

    $products = \App\Models\Product::when($search, function ($query) use ($search) {
        $query->where('name', 'like', '%' . $search . '%');
    })->get();

    return view('Front-End.shop', ['products' => $products]);
});
Route::view('/product', 'Front-End.product');
Route::get('/p/{slug}', function ($slug) {
    $product = \App\Models\Product::where('slug', $slug)->firstOrFail();
    return view('Front-End.product', ['product' => $product]);
});
Route::post('/cart/add/{product}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::get('/cart/remove/{id}', [CartController::class, 'remove']);
Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'store']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/my-orders', [OrderController::class, 'index'])->middleware('auth');
Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('auth');
Route::post('/my-orders/{id}/cancel', [OrderController::class, 'cancel'])->middleware('auth');
Route::view('/about', 'Front-End.about');
Route::view('/contact', 'Front-End.contact');
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');
