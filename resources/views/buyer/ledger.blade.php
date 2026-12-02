@extends('layouts.app')

@section('title', 'Budget Ledger')
@section('crumb', 'Budget Ledger')
@section('heading', 'Procurement Ledger')
@section('subtitle', 'Every purchase order you have placed, with its financial status.')

@section('content')
<div class="stats">
    <div class="card stat"><small>Awaiting acceptance</small><b>₱{{ number_format($pending, 2) }}</b><em>Pending orders</em></div>
    <div class="card stat"><small>Obligated</small><b>₱{{ number_format($obligated, 2) }}</b><em>Accepted, not yet received</em></div>
    <div class="card stat"><small>Disbursed</small><b>₱{{ number_format($disbursed, 2) }}</b><em>Received and completed</em></div>
    <div class="card stat"><small>Total committed</small><b>₱{{ number_format($obligated + $disbursed, 2) }}</b><em>Obligated + disbursed</em></div>
</div>

<div class="card">
  @if($orders->isEmpty())
    <p class="muted center">No transactions yet. Orders you place will be recorded here.</p>
  @else
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Date</th><th>Order</th><th>Cooperative</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($orders as $o)
          <tr>
            <td>{{ $o->created_at->format('d M Y') }}</td>
            <td>{{ $o->reference }}</td>
            <td>{{ $o->coop->organization ?? $o->coop->name }}</td>
            <td>{{ $o->summary() }}</td>
            <td>₱{{ number_format($o->total, 2) }}</td>
            <td><span class="badge {{ $o->badge() }}">{{ $o->label() }}</span></td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    <p class="muted small" style="margin-top:8px">Rejected and cancelled orders are listed for the record but are not counted in the totals above.</p>
  @endif
</div>
@endsection
