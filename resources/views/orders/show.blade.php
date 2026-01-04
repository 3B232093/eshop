<h2>訂單 #{{ $order->id }}</h2>
<p>下訂時間：{{ $order->created_at }}</p>

<ul>
  @foreach($order->orderItems as $orderItem)
    <li>
      {{ $orderItem->product->name }}
      （數量：{{ $orderItem->quantity }}）
    </li>
  @endforeach
</ul>
