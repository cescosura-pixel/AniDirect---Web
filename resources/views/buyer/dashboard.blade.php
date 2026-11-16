@extends('layouts.app')
@section('title','Procurement Dashboard')
@section('crumb','Procurement Workspace')
@section('heading','DepEd Division of Surigao City')
@section('subtitle','School Feeding Program · Institutional procurement overview')
@section('actions')
<a class="btn" href="{{ route('buyer.contracts') }}">Manage agreements</a>
<a class="btn primary" href="{{ route('buyer.marketplace') }}">＋ Create requisition</a>
@endsection
@section('content')
<div class="stats">
  <div class="card stat"><span class="stat-icon">₱</span><small>Annual budget utilization</small><b>₱740,000</b><em>74% of ₱1,000,000 allocated</em></div>
  <div class="card stat"><span class="stat-icon">▤</span><small>Active purchase orders</small><b>4 orders</b><em>2 deliveries expected this week</em></div>
  <div class="card stat"><span class="stat-icon">⇢</span><small>Incoming produce today</small><b>1,200 kg</b><em>ETA 08:40 AM · 1 shipment</em></div>
  <div class="card stat"><span class="stat-icon">✓</span><small>Pending inspection reports</small><b>2 reports</b><em class="w">Requires your review</em></div>
</div>
<div class="grid">
  <section class="card">
    <h3>Active procurement orders <a class="link small" href="{{ route('buyer.orders') }}">View all →</a></h3>
    @include('partials.table',['head'=>['Purchase order','Cooperative','Volume','Amount','Delivery','Status'],'rows'=>[
      ['PO-2026-DEPED-0092','Surigao Farmers Coop','1,200 kg','₱72,450','26 Sep 2026','~warn|In transit'],
      ['PO-2026-DEPED-0088','Mainit Vegetable Growers MPC','850 kg','₱41,600','28 Sep 2026','~info|Dispatched'],
      ['PO-2026-DEPED-0081','Placer Farmers Multipurpose Coop','640 kg','₱36,900','30 Sep 2026','~ok|Confirmed'],
    ]])
  </section>
  <section class="card">
    <h3>Upcoming deliveries</h3>
    <div class="list-item"><span><b>26 Sep · Carrots & pechay</b><br><small class="muted">1,200 kg · Surigao Farmers Coop</small></span><span class="badge warn">Arriving</span></div>
    <div class="list-item"><span><b>28 Sep · Sweet potato</b><br><small class="muted">850 kg · Mainit Growers MPC</small></span><span class="badge ok">Confirmed</span></div>
    <div class="list-item"><span><b>30 Sep · Saba banana</b><br><small class="muted">640 kg · Placer Farmers Coop</small></span><span class="badge ok">Confirmed</span></div>
    <a class="link small" href="{{ route('buyer.orders') }}">Track all deliveries →</a>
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
