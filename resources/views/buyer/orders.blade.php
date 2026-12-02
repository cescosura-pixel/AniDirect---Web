@extends('layouts.app')

@section('title', 'Orders')
@section('crumb', 'Procurement Orders')
@section('heading', 'My Purchase Orders')
@section('subtitle', 'Track your purchase orders from request to delivery.')

@section('content')
<div class="card">
    <div class="toolbar">
        <input placeholder="Search order ID, cooperative, or items..." data-search="#ord">
    </div>

    <div class="tabs" data-filter="#ord">
        <button class="on" data-val="">All</button>
        <button data-val="Pending">Pending</button>
        <button data-val="Accepted">Accepted</button>
        <button data-val="Completed">Completed</button>
        <button data-val="Rejected">Rejected</button>
        <button data-val="Cancelled">Cancelled</button>
    </div>

    @include('partials.order-list', ['orders' => $orders, 'role' => 'buyer', 'id' => 'ord'])
</div>
@endsection
