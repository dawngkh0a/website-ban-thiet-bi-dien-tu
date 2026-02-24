<?php

namespace App\Providers;
use App\Models\Category;
use App\Models\Cart;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
{
    // Chia sẻ categories cho toàn bộ view
    View::share('categories', Category::all());

    // Gộp tất cả biến cần share vào 1 composer
    View::composer('*', function ($view) {
        $authUser = Auth::check() ? Auth::user() : null;

        $cart = [];
        if ($authUser) {
            $cartItems = Cart::where('user_id', $authUser->id)->with('product')->get();
            foreach ($cartItems as $item) {
                $cart[$item->product_id] = [
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'image' => optional($item->product->images->first())->image_path ?? 'default.jpg',
                    'slug' => $item->product->slug,
                ];
            }
        } else {
            $cart = session()->get('cart', []);
        }

        $totalQuantity = array_sum(array_column($cart, 'quantity'));

        $view->with(compact('authUser', 'cart', 'totalQuantity'));
    });
}
}