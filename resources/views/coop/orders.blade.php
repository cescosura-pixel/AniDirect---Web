@extends('layouts.app')

@section('title', 'Orders')
@section('crumb', 'Procurement Orders')
@section('heading', 'Incoming Procurement Orders')
@section('subtitle', 'Review requests from institutional buyers, accept or reject them, and track delivery.')

@section('content')
<div class="card">
    <div class="toolbar">
        <input placeholder="Search order ID, buyer, or items..." data-search="#ord">
    </div>

    <div class="tabs" data-filter="#ord">
        <button type="button" class="on" data-val="">All</button>
        <button type="button" data-val="Pending">Pending</button>
        <button type="button" data-val="Accepted">Accepted</button>
        <button type="button" data-val="Completed">Completed</button>
        <button type="button" data-val="Rejected">Rejected</button>
        <button type="button" data-val="Cancelled">Cancelled</button>
    </div>

    @include('partials.order-list', ['orders' => $orders, 'role' => 'coop', 'id' => 'ord'])
</div>
@endsection