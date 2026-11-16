@extends('layouts.app')

@section('title', 'Market Demand')
@section('crumb', 'Market Intelligence')
@section('heading', 'Regional Commodity Price Tracking & Market Trends')
@section('subtitle', 'Regional commodity prices, demand signals and market movement for your cooperative’s produce.')

@section('content')
<p class="muted small" style="margin-bottom:10px">
    <span class="badge ok">LIVE</span> Updated 8:30 AM
</p>

<div class="card">
    @include('partials.table', [
        'head' => ['Commodity', 'Price / kg', 'Change', 'Regional Demand'],
        'rows' => [
            ['Saba Banana',  '₱32', '▲ 2.1%', '~ok|High'],
            ['Cassava',      '₱18', '▼ 0.8%', '~warn|Moderate'],
            ['Sweet Potato', '₱45', '▲ 4.5%', '~ok|High'],
            ['Carrots',      '₱40', '▬ 0.0%', '~info|Stable'],
        ],
    ])
</div>
@endsection
