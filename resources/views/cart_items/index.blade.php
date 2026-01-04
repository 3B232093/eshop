<x-layouts.app :title="__('Cart Items')">
    <h2>我的購物車</h2>

    <ul>
        @forelse ($cartItems as $cartItem)
            <li>{{ $cartItem->product->name }}</li>
        @empty
            <li>購物車目前沒有商品</li>
        @endforelse
    </ul>
</x-layouts.app>
