@extends('layouts.app')

@section('title', 'Pricing')
@section('subtitle', 'Monitor regional commodity prices and configure transparent procurement price controls.')
@section('crumb', 'Regional Market & Controls')
@section('heading', 'Regional Commodity Price Caps')

@section('actions')
    <button class="btn primary" data-modal="bc">
        Broadcast Sourcing Demand
    </button>
@endsection

@section('content')

<div class="card">
    @include('partials.table', [
        'head' => [
            'Commodity',
            'Current Cap / kg',
            'Market Avg',
            'Variance',
            'Action'
        ],
        'rows' => [
            [
                'Saba Banana',
                '₱42.50',
                '₱32.00',
                '~ok|Within cap',
                '!<button class="btn sm">Edit cap</button>'
            ],
            [
                'Sweet Potato',
                '₱55.00',
                '₱45.00',
                '~ok|Within cap',
                '!<button class="btn sm">Edit cap</button>'
            ],
            [
                'Carrots',
                '₱48.00',
                '₱49.20',
                '~err|Over cap',
                '!<button class="btn sm">Edit cap</button>'
            ],
        ]
    ])
</div>

<div class="modal" id="bc">
    <div class="box">
        <h3>Broadcast Sourcing Demand</h3>

        <form class="form-grid"
              onsubmit="event.preventDefault(); alert('Broadcast sent (demo)'); this.closest('.modal').classList.remove('open')">

            <label>
                Commodity
                <input required>
            </label>

            <label>
                Volume (kg)
                <input type="number">
            </label>

            <label class="full">
                Message
                <textarea rows="3"></textarea>
            </label>

            <div class="full actions">
                <button class="btn primary">Send</button>
                <button type="button" class="btn" data-close>
                    Cancel
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
