@extends('layouts.app')

@section('title', 'Logs')
@section('crumb', 'System Telemetry')
@section('heading', 'System Security Event Logs & API Traffic')
@section('subtitle', 'Monitor authentication events, API traffic and security-related system activity.')

@section('actions')
<button class="btn">Download Security Log CSV</button>
@endsection

@section('content')
<div class="card chart">
    <h3>API Requests (last 12 hours)</h3>
    <div class="bars"
         data-bars="[120,150,90,200,260,310,280,240,300,350,330,290]"
         data-labels='["1","2","3","4","5","6","7","8","9","10","11","12"]'></div>
</div>

<div class="card" style="margin-top:16px">
    @include('partials.table', [
        'head' => ['Time', 'Event', 'IP', 'Severity'],
        'rows' => [
            ['14:32:11', 'Admin login success',   '112.200.4.18', '~ok|Info'],
            ['14:10:02', 'Failed login ×3',       '203.177.9.2',  '~warn|Warning'],
            ['13:55:47', 'Price cap modified',    '112.200.4.18', '~info|Notice'],
            ['13:20:09', 'Unauthorized API call', '45.33.2.9',    '~err|Critical'],
        ],
    ])
</div>
@endsection
