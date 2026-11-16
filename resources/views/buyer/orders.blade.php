@extends('layouts.app')

@section('title', 'Orders')
@section('crumb', 'Procurement Orders')
@section('heading', 'Institutional Micro-Procurement Orders')
@section('subtitle', 'Review institutional purchase requests, track order progress and manage fulfilment.')

@section('content')
<div class="card">
    <div class="toolbar">
        <input placeholder="Search order ID, buyer, or items..." data-search="#ord">
    </div>

    <div class="tabs" data-filter="#ord">
        <button class="on" data-val="">All Orders</button>
        <button data-val="Pending">Pending</button>
        <button data-val="Accepted">Accepted</button>
        <button data-val="Completed">Completed</button>
    </div>

    @include('partials.table', [
        'id' => 'ord',
        'head' => ['Order', 'Buyer', 'Items', 'Amount', 'Status'],
        'rows' => [
            ['ORD-2025-089', 'DepEd Misamis Oriental', 'Saba Banana 2,500 kg',  '₱80,000', '~warn|Pending'],
            ['ORD-2025-084', 'DepEd Surigao City',     'Cassava 4,000 kg',      '₱72,000', '~ok|Accepted'],
            ['ORD-2025-078', 'LGU Madrid',             'Sweet Potato 1,500 kg', '₱67,500', '~info|Completed'],
        ],
    ])
</div>
@endsection
