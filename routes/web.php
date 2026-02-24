<?php

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes(); 
// Trang cho khách hàng chưa đăng nhập
Route::name('frontend.')->group(function () {
    // Trang chủ
    Route::get('/', [HomeController::class, 'getHome'])->name('frontend.home');
    Route::get('/home', [HomeController::class, 'getHome'])->name('home');

     // Hiển thị sản phẩm theo danh mục + thương hiệu (ưu tiên kiểm tra trước)
     Route::get('/products/{category}/{brand}', [HomeController::class, 'getProductsByBrand'])->whereAlpha('brand') 
     ->name('products.category.brand'); 
     // Chi tiết sản phẩm
     Route::get('/products/{category}/{product}', [HomeController::class, 'getProductDetail'])->name('products.product_detail');
 
    // Hiển thị sản phẩm theo danh mục
    Route::get('/products/{category?}', [HomeController::class, 'getProducts'])
            ->name('products.category');
    
    // Trang sản phẩm (tất cả sản phẩm)
    Route::get('/products/{category_slug?}', [HomeController::class, 'getProducts'])->name('products');
    
   // Đánh giá sản phẩm
   Route::post('/products/{category}/{product}', [ReviewController::class, 'store'])
   ->middleware('auth')
   ->name('products.reviews.store');

   // Tìm kiếm
   Route::get('/search-suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
   Route::get('/search', [SearchController::class, 'search'])->name('search');


    // Trang giỏ hàng
    Route::get('/cart', [CartController::class, 'getCart'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buy_now');
    Route::get('/remove/{row_id}', [CartController::class, 'removeFromCart'])->name('cart.delete');
   
});

    Route::get('/user/register', [HomeController::class, 'getRegister'])->name('user.register');
    Route::get('/user/login', [HomeController::class, 'getLogin'])->name('user.login');

    // Trang cho khách hàng đã đăng nhập
Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    // Trang chủ
    Route::get('/', [CustomerController::class, 'getHome'])->name('home');
    Route::get('/home', [CustomerController::class, 'getHome'])->name('home');

    //Dat hang
    Route::get('/checkout', [CustomerController::class, 'getCheckout'])->name('checkout');
    Route::post('/checkout', [CustomerController::class, 'postCheckout'])->name('checkout');
    Route::get('/checkout-complete', [CustomerController::class, 'getCheckoutComplete'])->name('checkout_complete');

    //Xem va cap nhat trang thai don hang
    Route::get('/order', [CustomerController::class, 'getOrder'])->name('order');
    Route::get('/order/{id}', [CustomerController::class, 'getOrder'])->name('order.details');
    Route::post('/order/{id}', [CustomerController::class, 'postOrder'])->name('order.details');

    //Cap nhat thong tin cho tai khoan
    Route::get('/profile', [CustomerController::class, 'getProfile'])->name('profile');
    Route::post('/profile', [CustomerController::class, 'postProfile'])->name('profile');

    Route::post('/logout', [CustomerController::class, 'postLogout'])->name('logout');
});

// Trang quản lý
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [AdminController::class, 'getHome'])->name('admin.home');
    Route::get('/home', [AdminController::class, 'getHome'])->name('home');
    
    // Routes chỉ dành cho admin
    Route::middleware(['only_admin'])->group(function () {
// Quản lý banner
    Route::get('/banners', [BannerController::class, 'getList'])->name('banners');
    Route::get('banners/create', [BannerController::class, 'getCreate'])->name('banners.create');
    Route::post('banners/create', [BannerController::class, 'postCreate'])->name('banners.create');
    Route::get('banners/edit/{id}', [BannerController::class, 'getEdit'])->name('banners.edit');
    Route::post('banners/edit/{id}', [BannerController::class, 'postEdit'])->name('banners.edit');
    Route::delete('banners/delete/{id}', [BannerController::class, 'getDelete'])->name('banners.delete');

// Quản lý danh mục
    Route::get('/categories', [CategoryController::class, 'getList'])->name('categories');
    Route::get('categories/create', [CategoryController::class, 'getCreate'])->name('categories.create');
    Route::post('categories/create', [CategoryController::class, 'postCreate'])->name('categories.create');
    Route::get('categories/edit/{id}', [CategoryController::class, 'getEdit'])->name('categories.edit');
    Route::post('categories/edit/{id}', [CategoryController::class, 'postEdit'])->name('categories.edit');
    Route::delete('categories/delete/{id}', [CategoryController::class, 'getDelete'])->name('categories.delete');

// Quản lý thương hiệu
    Route::get('/brands', [BrandController::class, 'getList'])->name('brands');
    Route::get('brands/create', [BrandController::class, 'getCreate'])->name('brands.create');
    Route::post('brands/create', [BrandController::class, 'postCreate'])->name('brands.create');
    Route::get('brands/edit/{id}', [BrandController::class, 'getEdit'])->name('brands.edit');
    Route::post('brands/edit/{id}', [BrandController::class, 'postEdit'])->name('brands.edit');
    Route::delete('brands/delete/{id}', [BrandController::class, 'getDelete'])->name('brands.delete');

// Quản lý trạng thái
    Route::get('/order_statuses', [OrderStatusController::class, 'getList'])->name('order_statuses');
    Route::get('order_statuses/create', [OrderStatusController::class, 'getCreate'])->name('order_statuses.create');
    Route::post('order_statuses/create', [OrderStatusController::class, 'postCreate'])->name('order_statuses.store');
    Route::get('order_statuses/edit/{id}', [OrderStatusController::class, 'getEdit'])->name('order_statuses.edit');
    Route::post('order_statuses/edit/{id}', [OrderStatusController::class, 'postEdit'])->name('order_statuses.update');
    Route::delete('order_statuses/delete/{id}', [OrderStatusController::class, 'getDelete'])->name('order_statuses.delete');

// Quản lý user
    Route::get('/users', [UserController::class, 'getList'])->name('users');
    Route::get('users/create', [UserController::class, 'getCreate'])->name('users.create');
    Route::post('users/create', [UserController::class, 'postCreate'])->name('users.create');
    Route::get('users/edit/{id}', [UserController::class, 'getEdit'])->name('users.edit');
    Route::post('users/edit/{id}', [UserController::class, 'postEdit'])->name('users.edit');
    Route::get('users/show/{id}', [UserController::class, 'getShow'])->name('users.show');
    Route::delete('users/delete/{id}', [UserController::class, 'getDelete'])->name('users.delete');

// Quản lý phân quyền
    Route::get('/roles', [RoleController::class, 'getList'])->name('roles');
    Route::get('roles/create', [RoleController::class, 'getCreate'])->name('roles.create');
    Route::post('roles/create', [RoleController::class, 'postCreate'])->name('roles.create');
    Route::get('roles/edit/{id}', [RoleController::class, 'getEdit'])->name('roles.edit');
    Route::post('roles/edit/{id}', [RoleController::class, 'postEdit'])->name('roles.edit');
    Route::delete('roles/delete/{id}', [RoleContsroller::class, 'getDelete'])->name('roles.delete');    

    });

// Quản lý đơn hàng
    Route::get('/orders', [OrderController::class, 'getList'])->name('orders'); // Danh sách đơn hàng
    Route::get('orders/create', [OrderController::class, 'getCreate'])->name('orders.create'); // Form tạo đơn hàng
    Route::post('orders/create', [OrderController::class, 'postCreate'])->name('orders.store'); // Xử lý tạo đơn hàng
    Route::get('orders/edit/{id}', [OrderController::class, 'getEdit'])->name('orders.edit'); // Form chỉnh sửa đơn hàng
    Route::post('orders/edit/{id}', [OrderController::class, 'postEdit'])->name('orders.update'); // Xử lý cập nhật đơn hàng
    Route::delete('orders/delete/{id}', [OrderController::class, 'getDelete'])->name('orders.delete'); // Xóa đơn hàng

// Quản lý sản phẩm
    Route::get('/products', [ProductController::class, 'getList'])->name('products');
    Route::get('products/create', [ProductController::class, 'getCreate'])->name('products.create');
    Route::post('products/create', [ProductController::class, 'postCreate'])->name('products.store');
    Route::get('products/edit/{id}', [ProductController::class, 'getEdit'])->name('products.edit');
    Route::post('products/edit/{id}', [ProductController::class, 'postEdit'])->name('products.edit');
    Route::delete('products/delete/{id}', [ProductController::class, 'getDelete'])->name('products.delete');

    Route::post('/logout', [AdminController::class, 'postLogout'])->name('logout');

});