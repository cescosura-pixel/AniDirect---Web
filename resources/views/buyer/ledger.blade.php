@extends('layouts.app')

@section('title', 'Budget Ledger')
@section('crumb', 'Budget Ledger')
@section('heading', 'Agency Budget Disbursement & COA Audit Ledger')
@section('subtitle', 'Track budget allocation, obligations, disbursements and supporting audit records.')

@section('actions')
<button class="btn">Export Liquidation Package</button>
@endsection

@section('content')
<div class="stats">
    <div class="card stat">
        <small>Allocated Program Budget</small>
        <b>₱1,000,000</b>
    </div>
    <div class="card stat">
        <small>Obligated</small>
        <b>₱740,000</b>
    </div>
    <div class="card stat">
        <small>Disbursed</small>
        <b>₱520,000</b>
    </div>
    <div class="card stat">
        <small>Remaining</small>
        <b>₱260,000</b>
    </div>
</div>

<div class="card">
    <p class="muted small">ASA-13-2026-00418 · DepEd SBFP FY2026</p>

    @include('partials.table', [
        'head' => ['Date', 'PO', 'Description', 'Amount', 'Status'],
        'rows' => [
            ['12 Sep 2026', 'PO-0092', 'Carrots 1,200 kg',    '₱72,450', '~warn|Obligated'],
            ['08 Sep 2026', 'PO-0088', 'Sweet potato 850 kg', '₱41,600', '~ok|Disbursed'],
            ['01 Sep 2026', 'PO-0075', 'Banana 640 kg',       '₱36,900', '~ok|Disbursed'],
        ],
    ])
</div>
@endsection
