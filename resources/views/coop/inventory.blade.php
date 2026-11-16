@extends('layouts.app')
@section('title','Produce Inventory')@section('crumb','Inventory Management')@section('heading','Produce Inventory Catalog')
@section('subtitle','Maintain your available produce lots, stock levels and indicative selling prices.')
@section('actions')<button class="btn primary" data-modal="addProduce">＋ Add new produce</button>@endsection
@section('content')
<div class="stats">
  <div class="card stat"><small>Total active produce lots</small><b>12 lots</b><em>Across 4 commodities</em></div>
  <div class="card stat"><small>Total available stock</small><b>14,250 kg</b><em>Updated today</em></div>
  <div class="card stat"><small>Low stock alerts</small><b>2 items</b><em class="w">Restock or update forecast</em></div>
  <div class="card stat"><small>Average listing price</small><b>₱33.75/kg</b><em>Regional market reference</em></div>
</div>
<section class="card">
  <div class="toolbar"><input placeholder="Search produce or category..." data-search="#inv"><select onchange="document.querySelectorAll('#inv tbody tr').forEach(r=>r.hidden=!!this.value&&!r.textContent.includes(this.value))"><option value="">All categories</option><option>Root Crops</option><option>Fruits</option><option>Vegetables</option></select><select><option>All stock status</option><option>In stock</option><option>Low stock</option></select></div>
  @include('partials.table',['id'=>'inv','head'=>['Produce / lot','Category','Available stock','Price / kg','Stock status','Action'],'rows'=>[
    ['!<span class="product-cell"><span class="product-thumb banana">🍌</span><b>Saba Banana</b></span>','Fruits','5,200 kg','₱32.00','~ok|In stock','!<button class="btn sm" data-modal="addProduce">Edit listing</button>'],
    ['!<span class="product-cell"><span class="product-thumb cassava">🥔</span><b>Cassava</b></span>','Root Crops','4,100 kg','₱18.00','~ok|In stock','!<button class="btn sm" data-modal="addProduce">Edit listing</button>'],
    ['!<span class="product-cell"><span class="product-thumb sweet">🍠</span><b>Sweet Potato</b></span>','Root Crops','1,950 kg','₱45.00','~warn|Low stock','!<button class="btn sm" data-modal="addProduce">Edit listing</button>'],
    ['!<span class="product-cell"><span class="product-thumb carrot">🥕</span><b>Carrots</b></span>','Vegetables','3,000 kg','₱40.00','~ok|In stock','!<button class="btn sm" data-modal="addProduce">Edit listing</button>'],
  ]])
</section>
<div class="modal" id="addProduce"><div class="box"><h3>Add / edit produce listing</h3><form class="form-grid" onsubmit="event.preventDefault();this.closest('.modal').classList.remove('open')">
<label class="full">Produce name<input required placeholder="Enter produce name"></label><label>Category<select><option>Root Crops</option><option>Fruits</option><option>Vegetables</option></select></label><label>Stock available (kg)<input type="number" min="0" placeholder="0"></label><label>Price per kg (₱)<input type="number" min="0" step=".01" placeholder="0.00"></label><label>Harvest date<input type="date"></label><label class="full">Listing notes<textarea rows="2" placeholder="Quality grade, packaging or delivery notes"></textarea></label><div class="full actions"><button class="btn primary">Save produce listing</button><button type="button" class="btn" data-close>Cancel</button></div>
</form></div></div>
@endsection
