@extends('layouts.app')

@section('title', 'Audit')
@section('crumb', 'Compliance Audits')
@section('heading', 'System-Wide B2B Compliance Audits')
@section('subtitle', 'Inspect platform-wide procurement activity and identify compliance exceptions.')

@section('actions')
<button class="btn">Export Regulatory Ledger</button>
@endsection

@section('content')
<div class="card">
    <div class="toolbar">
        <input type="date">
        <input type="date">
        <input placeholder="Search transaction..." data-search="#aud">
    </div>

    @include('partials.table', [
        'id' => 'aud',
        'head' => ['Transaction', 'Date', 'Parties', 'Amount', 'Result'],
        'rows' => [
            ['TXN-90281-A', '2026-03-12 14:32', 'DepEd Surigao ↔ Madrid Coop', '₱72,450', '~ok|Compliant pass'],
            ['TXN-90277-C', '2026-03-11 09:10', 'LGU Placer ↔ Placer Coop',    '₱41,600', '~err|Flagged'],
            ['TXN-90260-B', '2026-03-09 16:45', 'DepEd ↔ Mainit MPC',          '₱36,900', '~ok|Compliant pass'],
        ],
    ])
</div>
@endsection
