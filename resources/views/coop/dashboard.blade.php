@extends('layouts.app')
@section('title','Dashboard')
@section('crumb','Cooperative Workspace')
@section('heading','Cooperative Executive Dashboard')
@section('subtitle','A live overview of your cooperative’s inventory, harvest activity and institutional orders.')
@section('actions')
<a class="btn" href="{{ route('coop.planner') }}">＋ Plan harvest</a>
<a class="btn primary" href="{{ route('coop.inventory') }}">＋ Add produce</a>
@endsection
@section('content')
<div class="stats">
  <div class="card stat"><span class="stat-icon">▤</span><small>Total available produce</small><b>14,250 <small style="display:inline;text-transform:none;letter-spacing:0;font-size:11px">kg</small></b><em>Across 12 active produce lots</em></div>
  <div class="card stat"><span class="stat-icon">▦</span><small>Active harvest batches</small><b>8 batches</b><em>3 expected this month</em></div>
  <div class="card stat"><span class="stat-icon">⇄</span><small>Pending bulk orders</small><b>5 orders</b><em class="w">2 require your attention</em></div>
  <div class="card stat"><span class="stat-icon">₱</span><small>Monthly gross revenue</small><b>₱482,000</b><em>＋12.4% from last month</em></div>
</div>
<div class="grid">
  <section class="card chart">
    <h3>Sales performance <span class="badge ok">＋12.4% this month</span></h3>
    <p class="muted small">Monthly sales revenue · May–October 2026</p>
    <div class="bars" data-bars="[210,260,240,330,390,482]" data-labels='["May","Jun","Jul","Aug","Sep","Oct"]'></div>
    <div class="chart-legend"><span>● Revenue in ₱ thousands</span><span>Updated 8:30 AM</span></div>
  </section>
  <section class="card">
    <h3>Upcoming harvest schedule <a class="link small" href="{{ route('coop.planner') }}">View calendar →</a></h3>
    <div class="list-item"><div style="display:flex;gap:10px;align-items:center"><div class="date">OCT<b>12</b></div><div><b>Sweet Potato · Batch 4</b><br><small class="muted">Estimated yield: 1,800 kg</small></div></div><span class="badge info">Growing</span></div>
    <div class="list-item"><div style="display:flex;gap:10px;align-items:center"><div class="date">OCT<b>18</b></div><div><b>Saba Banana · Batch B3</b><br><small class="muted">Estimated yield: 3,200 kg</small></div></div><span class="badge ok">Ready</span></div>
    <div class="list-item"><div style="display:flex;gap:10px;align-items:center"><div class="date">NOV<b>05</b></div><div><b>Cassava · Batch B</b><br><small class="muted">Estimated yield: 4,000 kg</small></div></div><span class="badge warn">Growing</span></div>
  </section>
</div>
<section class="card" style="margin-top:14px">
  <h3>Institutional micro-procurement orders <a class="link small" href="{{ route('coop.orders') }}">View all orders →</a></h3>
  <div class="toolbar"><span class="muted small">Review requests from verified institutional buyers and respond to pending orders.</span></div>
  @include('partials.table',['head'=>['Order ID','Institutional buyer','Produce / volume','Order value','Status','Action'],'rows'=>[
    ['ORD-2025-089','DepEd Misamis Oriental','Saba Banana · 2,500 kg','₱80,000','~warn|Pending review','!<button class="btn sm good" data-confirm="Approve this order?" data-done>Approve</button>'],
    ['ORD-2025-084','DepEd Surigao City','Cassava · 4,000 kg','₱72,000','~ok|Accepted','!<a class="btn sm" href="'.route('coop.orders').'">View details</a>'],
    ['ORD-2025-078','LGU Madrid','Sweet Potato · 1,500 kg','₱67,500','~info|Completed','Disbursed'],
  ]])
</section>
@endsection
