@extends('layouts.app')

@section('title', 'Contracts')
@section('crumb', 'Contracts')
@section('heading', 'Standing Bulk Supply Agreements & Seasonal Planning')
@section('subtitle', 'Manage standing supply agreements, committed volumes and seasonal procurement plans.')

@section('actions')
<button class="btn primary" type="button">+ Draft New Supply Agreement</button>
@endsection

@section('content')
<div class="stats">
    <div class="card stat">
        <small>Total Committed Annual</small>
        <b>₱1.2M</b>
    </div>
    <div class="card stat">
        <small>Active Agreements</small>
        <b>6</b>
    </div>
    <div class="card stat">
        <small>Expiring Soon</small>
        <b>1</b>
        <em class="w">30 days</em>
    </div>
    <div class="card stat">
        <small>Fulfilment Rate</small>
        <b>96%</b>
    </div>
</div>

<div class="card">
    @include('partials.table', [
        'head' => ['Agreement', 'Cooperative', 'Commodity', 'Annual Volume', 'Status'],
        'rows' => [
            ['SA-2026-001', 'Surigao Farmers Coop', 'Carrots',      '12,000 kg', '~ok|Active'],
            ['SA-2026-002', 'Madrid Agrarian Coop', 'Sweet Potato', '9,500 kg',  '~ok|Active'],
            ['SA-2026-003', 'Placer Farmers MPC',   'Banana',       '7,000 kg',  '~warn|Expiring'],
        ],
    ])
</div>
@endsection