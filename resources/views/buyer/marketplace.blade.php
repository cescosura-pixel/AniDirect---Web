@extends('layouts.app')

@section('title', 'Marketplace')
@section('crumb', 'Produce Sourcing')
@section('heading', 'Direct Agricultural Micro-Procurement Marketplace')
@section('subtitle', 'Browse available produce from verified local cooperatives and build your procurement requisition.')

@section('content')
<div class="market-banner">
    <div>
        <span class="eyebrow">SAGIP SAKA ACCREDITED SUPPLIERS</span>
        <h2>Fresh from local farms.<br>Ready for your institution.</h2>
        <p>Source quality agricultural produce directly from accredited cooperatives.</p>
    </div>
    <div class="market-banner-mark">Ani<span>Direct</span></div>
</div>

<div class="toolbar market-toolbar">
    <input placeholder="Search produce, commodity or cooperative..." data-search="#mk">

    <select data-cards="#mk">
        <option value="">All categories</option>
        <option>Root Crops</option>
        <option>Vegetables</option>
        <option>Fruits</option>
    </select>

    <select>
        <option>Sort: Recommended</option>
        <option>Price: Low to high</option>
        <option>Available stock</option>
    </select>
</div>

<div class="cards" id="mk">
    @foreach([
        ['Sweet Potato', 'Root Crops', 'Madrid Agrarian Coop', '₱45 / kg', '1,950 kg', '🍠', 'Produce ready for bulk procurement'],
        ['Carrots',      'Vegetables', 'Surigao Farmers Coop', '₱40 / kg', '3,000 kg', '🥕', 'Freshly harvested · Grade A'],
        ['Saba Banana',  'Fruits',     'Placer Farmers MPC',   '₱32 / kg', '5,200 kg', '🍌', 'Available for scheduled delivery'],
        ['Cassava',      'Root Crops', 'Madrid Agrarian Coop', '₱18 / kg', '4,100 kg', '🥔', 'Locally grown root crop'],
        ['Pechay',       'Vegetables', 'Mainit Growers MPC',   '₱35 / kg', '900 kg',   '🥬', 'Fresh leafy vegetables'],
    ] as [$n, $c, $co, $p, $s, $emoji, $desc])
        <article class="card produce-card item" data-cat="{{ $c }}">
            <div class="produce-art">
                <span class="produce-category">{{ $c }}</span>
                <span class="produce-emoji">{{ $emoji }}</span>
                <small>VERIFIED COOPERATIVE</small>
            </div>

            <div class="produce-info">
                <h3>{{ $n }}</h3>
                <p class="muted small">{{ $co }}</p>
                <p class="muted small">{{ $desc }}</p>

                <div class="produce-meta">
                    <span>
                        <small>AVAILABLE STOCK</small>
                        <b>{{ $s }}</b>
                    </span>
                    <span>
                        <small>UNIT PRICE</small>
                        <b class="price">{{ $p }}</b>
                    </span>
                </div>

                <button class="btn primary block sm"
                        onclick="this.textContent='Added to requisition ✓'; this.disabled=true">
                    ＋ Add to requisition
                </button>
            </div>
        </article>
    @endforeach
</div>
@endsection
