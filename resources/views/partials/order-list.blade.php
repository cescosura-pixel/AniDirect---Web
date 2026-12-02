{{-- @include('partials.order-list', ['orders' => $orders, 'role' => 'coop'|'buyer', 'id' => 'ord']) --}}
@php $id = $id ?? 'ord'; @endphp
@if($orders->isEmpty())
  <div class="empty-state" style="text-align:center;padding:34px 12px">
    <b>No orders yet</b>
    <p class="muted small" style="margin:6px 0 14px">
      {{ $role === 'buyer' ? 'Orders you place from the marketplace will appear here.' : 'Orders from institutional buyers will appear here once they place them.' }}
    </p>
    @if($role === 'buyer')<a class="btn primary sm" href="{{ route('buyer.marketplace') }}">Browse marketplace</a>@endif
  </div>
@else
<div class="tbl-wrap">
<table class="tbl" id="{{ $id }}">
  <thead><tr>
    <th>Order</th><th>{{ $role === 'coop' ? 'Buyer' : 'Cooperative' }}</th><th>Items</th><th>Amount</th><th>Delivery</th><th>Status</th><th>Action</th>
  </tr></thead>
  <tbody>
  @foreach($orders as $o)
    @php $party = $role === 'coop' ? $o->buyer : $o->coop; @endphp
    <tr>
      <td><b>{{ $o->reference }}</b><br><small class="muted">{{ $o->created_at->format('d M Y, g:i A') }}</small></td>
      <td>{{ $party->organization ?? $party->name }}</td>
      <td>
        @foreach($o->items as $i)
          <div>{{ $i->name }} · {{ number_format($i->quantity_kg) }} kg <small class="muted">@ ₱{{ number_format($i->price_per_kg, 2) }}</small></div>
        @endforeach
        @if($o->notes)<small class="muted">Note: {{ $o->notes }}</small>@endif
      </td>
      <td>₱{{ number_format($o->total, 2) }}</td>
      <td>{{ $o->delivery_date->format('d M Y') }}</td>
      <td><span class="badge {{ $o->badge() }}">{{ $o->label() }}</span></td>
      <td style="white-space:nowrap">
        @if($role === 'coop' && $o->status === 'pending')
          <form method="POST" action="{{ route('coop.orders.accept', $o) }}" data-once style="display:inline">@csrf
            <button class="btn sm good" data-confirm="Accept {{ $o->reference }}? You commit to deliver by {{ $o->delivery_date->format('d M Y') }}.">Accept</button></form>
          <form method="POST" action="{{ route('coop.orders.reject', $o) }}" data-once style="display:inline">@csrf
            <button class="btn sm danger" data-confirm="Reject {{ $o->reference }}? The reserved stock goes back to your inventory.">Reject</button></form>
        @elseif($role === 'buyer' && $o->status === 'pending')
          <form method="POST" action="{{ route('buyer.orders.cancel', $o) }}" data-once style="display:inline">@csrf
            <button class="btn sm danger" data-confirm="Cancel {{ $o->reference }}? This can't be undone.">Cancel order</button></form>
        @elseif($role === 'buyer' && $o->status === 'accepted')
          <form method="POST" action="{{ route('buyer.orders.receive', $o) }}" data-once style="display:inline">@csrf
            <button class="btn sm good" data-confirm="Confirm you received everything in {{ $o->reference }}?">Mark received</button></form>
        @else
          <span class="muted small">—</span>
        @endif
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
</div>
<p class="muted small" style="margin-top:8px">
  @if($role === 'coop') Accepting commits you to the delivery date. Rejecting returns the reserved stock to your inventory.
  @else Pending orders can be cancelled. Once the cooperative accepts, confirm receipt when the delivery arrives. @endif
</p>
@endif
