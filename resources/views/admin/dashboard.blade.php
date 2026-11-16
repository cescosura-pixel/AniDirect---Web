@extends('layouts.app')
@section('title','Platform Overview')
@section('crumb','Regional Platform Overview')
@section('heading','Caraga Region · Surigao del Norte Hub')
@section('subtitle','System-wide procurement activity, cooperative compliance and platform health at a glance.')
@section('actions')<span class="badge ok">● All systems operational</span>@endsection
@section('content')
<div class="stats">
  <div class="card stat"><span class="stat-icon">₱</span><small>Total procurement value</small><b>₱14.85M</b><em>＋8.4% vs last quarter</em></div>
  <div class="card stat"><span class="stat-icon">♧</span><small>Accredited cooperatives</small><b>42</b><em>3 pending final approval</em></div>
  <div class="card stat"><span class="stat-icon">◈</span><small>Compliance exceptions</small><b>18</b><em class="w">4 flagged for review</em></div>
  <div class="card stat"><span class="stat-icon">⚑</span><small>Critical health alerts</small><b>6</b><em class="r">Requires immediate attention</em></div>
</div>
<div class="grid">
  <section class="card chart">
    <h3>Procurement volume & price variance</h3>
    <p class="muted small">Regional procurement activity · Weekly monitoring</p>
    <div class="bars" data-bars="[8,5,14,18,21,12,26,28,24,33,38,42,36,50]" data-labels='["W1","W2","W3","W4","W5","W6","W7","W8","W9","W10","W11","W12","W13","W14"]'></div>
    <div class="chart-legend"><span>● Procurement volume index</span><span>Price cap: <b>₱42.50 / kg</b></span></div>
  </section>
  <section class="card">
    <h3>Pending accreditation queue <a class="link small" href="{{ route('admin.verification') }}">Review all →</a></h3>
    @foreach([['Surigao Agri-Coop (SACON)','9520-CAR-102'],['Placer Coconut Growers Org','8411-CAR-041'],['Tubod Multi-Purpose Coop','4410-CAR-099']] as [$n,$r])
    <div class="list-item"><span><b>{{ $n }}</b><br><small class="muted">CDA Reg. {{ $r }}</small></span><a class="btn sm" href="{{ route('admin.verification') }}">Inspect</a></div>
    @endforeach
    <p class="center"><a class="link small" href="{{ route('admin.verification') }}">Review pending accreditations →</a></p>
  </section>
</div>
<section class="card" style="margin-top:14px">
  <h3>Platform oversight quick access</h3>
  <div class="cards">
    <a class="list-item" href="{{ route('admin.pricing') }}"><span><b>Regional price caps</b><br><small class="muted">Review commodity pricing rules</small></span><span class="link">→</span></a>
    <a class="list-item" href="{{ route('admin.audit') }}"><span><b>Compliance audits</b><br><small class="muted">Inspect procurement transactions</small></span><span class="link">→</span></a>
    <a class="list-item" href="{{ route('admin.logs') }}"><span><b>Security event logs</b><br><small class="muted">Monitor platform activity</small></span><span class="link">→</span></a>
  </div>
</section>
@endsection
