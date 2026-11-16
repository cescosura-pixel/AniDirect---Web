@extends('layouts.app')

@section('title', 'Sales')
@section('crumb', 'Sales / Revenue Analytics')
@section('heading', 'Revenue Analytics')
@section('subtitle', 'Monitor sales performance, revenue trends and outstanding receivables.')

@section('actions')
<button class="btn">Export Sales Report</button>
@endsection

@section('content')
<div class="stats">
    <div class="card stat">
        <small>Total Volume Sold</small>
        <b>1,240,500 kg</b>
        <em>+12.4% vs last month</em>
    </div>
    <div class="card stat">
        <small>Gross Revenue</small>
        <b>₱482,000</b>
        <em>Across 9 commodity lots</em>
    </div>
    <div class="card stat">
        <small>Avg Price / kg</small>
        <b>₱38.90</b>
    </div>
    <div class="card stat">
        <small>Open Receivables</small>
        <b>₱96,500</b>
        <em class="w">3 invoices</em>
    </div>
</div>

<div class="card chart">
    <h3>Monthly Revenue (₱ thousand)</h3>
    <div class="bars"
         data-bars="[210,260,240,330,390,482]"
         data-labels='["May","Jun","Jul","Aug","Sep","Oct"]'></div>
</div>
@endsection
