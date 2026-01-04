<h2>我的訂單</h2>

@forelse ($orders as $order)
  <div style="margin-bottom:12px;">
    <div>訂單編號：{{ $order->id }}</div>
    <div>下訂時間：{{ $order->created_at }}</div>

    <div>
      商品：
      @foreach($order->orderItems as $item)
        {{ $item->product->name }}
      @endforeach
    </div>

    <a href="{{ route('orders.show', $order) }}">查看</a>
  </div>
@empty
  <p>目前沒有訂單</p>
@endforelse
