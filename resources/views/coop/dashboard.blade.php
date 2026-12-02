@extends('layouts.app')
@section('title','Dashboard')
@section('crumb','Cooperative Workspace')
@section('heading','Cooperative Executive Dashboard')
@section('subtitle','A live overview of your cooperative’s inventory and institutional orders.')
@section('actions')
<a class="btn" href="{{ route('coop.orders') }}">View orders</a>
<a class="btn primary" href="{{ route('coop.inventory') }}">＋ Add produce</a>
@endsection
@section('content')
<div class="stats">
  <div class="card stat"><span class="stat-icon">▤</span><small>Total available produce</small><b>{{ number_format($stock) }} <small style="display:inline;text-transform:none;letter-spacing:0;font-size:11px">kg</small></b><em>Across {{ $lots }} {{ $lots === 1 ? 'produce lot' : 'produce lots' }}</em></div>
  <div class="card stat"><span class="stat-icon">▦</span><small>Low stock alerts</small><b>{{ $low }} {{ $low === 1 ? 'item' : 'items' }}</b><em @class(['w' => $low > 0])>{{ $low > 0 ? 'Restock or update stock levels' : 'All stock levels healthy' }}</em></div>
  <div class="card stat"><span class="stat-icon">⇄</span><small>Pending orders</small><b>{{ $pending }} {{ $pending === 1 ? 'order' : 'orders' }}</b><em @class(['w' => $pending > 0])>{{ $pending > 0 ? 'Awaiting your decision' : 'Nothing waiting on you' }}</em></div>
  <div class="card stat"><span class="stat-icon">₱</span><small>Confirmed revenue this month</small><b>₱{{ number_format($monthRev, 2) }}</b><em>Accepted and completed orders</em></div>
</div>
<div class="grid">
  <section class="card chart">
    <h3>Sales performance</h3>
    <p class="muted small">Confirmed revenue per month (₱ thousands)</p>
    @if(array_sum($chart['values']) > 0)
      <div class="bars" data-bars='@json($chart['values'])' data-labels='@json($chart['labels'])'></div>
    @else
      <p class="muted center">No confirmed sales yet. Revenue appears here once you accept an order.</p>
    @endif
  </section>
  <section class="card">
    <h3>Upcoming deliveries <a class="link small" href="{{ route('coop.orders') }}">View orders →</a></h3>
    @forelse($deliveries as $o)
      <div class="list-item"><div style="display:flex;gap:10px;align-items:center"><div class="date">{{ strtoupper($o->delivery_date->format('M')) }}<b>{{ $o->delivery_date->format('d') }}</b></div><div><b>{{ $o->summary() }}</b><br><small class="muted">{{ $o->reference }} · {{ $o->buyer->organization ?? $o->buyer->name }}</small></div></div><span class="badge ok">Accepted</span></div>
    @empty
      <p class="muted center">No accepted orders to deliver.</p>
    @endforelse
  </section>
</div>
<section class="card" style="margin-top:14px">
  <h3>Recent orders <a class="link small" href="{{ route('coop.orders') }}">View all orders →</a></h3>
  @include('partials.order-list', ['orders' => $recent, 'role' => 'coop', 'id' => 'recent'])
</section>
@endsection
