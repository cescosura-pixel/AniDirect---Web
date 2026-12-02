@extends('layouts.app')

@section('title', 'Sales')
@section('crumb', 'Sales / Revenue Analytics')
@section('heading', 'Revenue Analytics')
@section('subtitle', 'Sales from accepted and completed orders.')

@section('content')
<div class="stats">
    <div class="card stat"><small>Total volume sold</small><b>{{ number_format($kg) }} kg</b><em>Accepted + completed orders</em></div>
    <div class="card stat"><small>Gross revenue</small><b>₱{{ number_format($revenue, 2) }}</b><em>Across {{ $lots }} {{ $lots === 1 ? 'commodity' : 'commodities' }}</em></div>
    <div class="card stat"><small>Avg price / kg</small><b>₱{{ number_format($avg, 2) }}</b></div>
    <div class="card stat"><small>Open receivables</small><b>₱{{ number_format($receivable, 2) }}</b><em @class(['w' => $receivableN > 0])>{{ $receivableN }} {{ $receivableN === 1 ? 'order' : 'orders' }} awaiting buyer receipt</em></div>
</div>

<div class="card chart">
    <h3>Monthly revenue (₱ thousand)</h3>
    @if(array_sum($chart['values']) > 0)
        <div class="bars" data-bars='@json($chart['values'])' data-labels='@json($chart['labels'])'></div>
    @else
        <p class="muted center">No confirmed sales yet.</p>
    @endif
</div>

@if($byCommodity->isNotEmpty())
<div class="card" style="margin-top:14px">
    <h3>Sales by commodity</h3>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Commodity</th><th>Volume sold</th><th>Revenue</th></tr></thead>
        <tbody>
        @foreach($byCommodity as $row)
          <tr><td>{{ $row->name }}</td><td>{{ number_format($row->kg) }} kg</td><td>₱{{ number_format($row->revenue, 2) }}</td></tr>
        @endforeach
        </tbody>
      </table>
    </div>
</div>
@endif
@endsection
