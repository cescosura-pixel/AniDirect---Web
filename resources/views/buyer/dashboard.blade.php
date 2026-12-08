@extends('layouts.app')
@section('title','Procurement Dashboard')
@section('crumb','Procurement Workspace')
@section('heading', auth()->user()->organization ?: auth()->user()->name)
@section('subtitle','Institutional procurement overview')
@section('actions')
<a class="btn" href="{{ route('buyer.orders') }}">My orders</a>
<a class="btn primary" href="{{ route('buyer.marketplace') }}">＋ Create requisition</a>
@endsection
@section('content')
<div class="stats">
  <div class="card stat"><span class="stat-icon">₱</span><small>Confirmed spend</small><b>₱{{ number_format($committed, 2) }}</b><em>Accepted and completed orders</em></div>
  <div class="card stat"><span class="stat-icon">▤</span><small>Active purchase orders</small><b>{{ $activeCount }} {{ $activeCount === 1 ? 'order' : 'orders' }}</b><em>{{ $awaiting }} awaiting cooperative response</em></div>
  <div class="card stat"><span class="stat-icon">⇢</span><small>Deliveries in the next 7 days</small><b>{{ $week->count() }} {{ $week->count() === 1 ? 'order' : 'orders' }}</b><em>{{ number_format($week->sum(fn ($o) => $o->totalKg())) }} kg expected</em></div>
  <div class="card stat"><span class="stat-icon">✓</span><small>Awaiting your receipt</small><b>{{ $toReceive }} {{ $toReceive === 1 ? 'order' : 'orders' }}</b><em @class(['w' => $toReceive > 0])>{{ $toReceive > 0 ? 'Confirm when delivered' : 'All caught up' }}</em></div>
</div>
<div class="grid">
  <section class="card">
    <h3>Recent orders <a class="link small" href="{{ route('buyer.orders') }}">View all →</a></h3>
    @include('partials.order-list', ['orders' => $recent, 'role' => 'buyer', 'id' => 'recent'])
  </section>
  <section class="card">
    <h3>Upcoming deliveries</h3>
    @forelse($deliveries as $o)
      <div class="list-item"><span><b>{{ $o->delivery_date->format('d M Y') }} · {{ $o->summary() }}</b><br><small class="muted">{{ $o->reference }} · {{ $o->coop->organization ?? $o->coop->name }}</small></span><span class="badge ok">Accepted</span></div>
    @empty
      <p class="muted center">No accepted deliveries yet.</p>
    @endforelse
  </section>
</div>
<section class="card" style="margin-top:14px">
  <h3>Procurement shortcuts</h3>
  <div class="cards">
    <a class="list-item" href="{{ route('buyer.marketplace') }}"><span><b>Browse produce catalog</b><br><small class="muted">Source from accredited cooperatives</small></span><span class="link">→</span></a>
    <a class="list-item" href="{{ route('buyer.ledger') }}"><span><b>Budget & COA ledger</b><br><small class="muted">Review obligations and disbursements</small></span><span class="link">→</span></a>
    <a class="list-item" href="{{ route('buyer.contracts') }}"><span><b>Standing agreements</b><br><small class="muted">Manage recurring supply commitments</small></span><span class="link">→</span></a>
  </div>
</section>
@endsection