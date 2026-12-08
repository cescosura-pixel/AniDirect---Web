@extends('layouts.app')
@section('title','Produce Inventory')@section('crumb','Inventory Management')@section('heading','Produce Inventory Catalog')
@section('subtitle','Maintain your available produce lots, stock levels and selling prices. In-stock lots are visible to buyers in the marketplace.')
@section('actions')<button type="button" class="btn primary" data-modal="addProduce">＋ Add new produce</button>@endsection
@section('content')
<div class="stats">
  <div class="card stat"><small>Total produce lots</small><b>{{ $stats['lots'] }} {{ $stats['lots'] === 1 ? 'lot' : 'lots' }}</b><em>Across {{ $stats['commodities'] }} {{ $stats['commodities'] === 1 ? 'commodity' : 'commodities' }}</em></div>
  <div class="card stat"><small>Total available stock</small><b>{{ number_format($stats['stock']) }} kg</b><em>Not including kg reserved by orders</em></div>
  <div class="card stat"><small>Low stock alerts</small><b>{{ $stats['low'] }} {{ $stats['low'] === 1 ? 'item' : 'items' }}</b><em @class(['w' => $stats['low'] > 0])>{{ $stats['low'] > 0 ? 'Restock or update stock levels' : 'All stock levels healthy' }}</em></div>
  <div class="card stat"><small>Average listing price</small><b>₱{{ number_format($stats['avg_price'], 2) }}/kg</b><em>Across your listings</em></div>
</div>
@php
  $rows = $listings->map(function ($l) {
      $payload = e(json_encode([
          'action'       => route('coop.inventory.update', $l),
          'id'           => $l->id,
          'name'         => $l->name,
          'category'     => $l->category,
          'stock_kg'     => $l->stock_kg,
          'price_per_kg' => $l->price_per_kg,
          'harvest_date' => $l->harvest_date?->format('Y-m-d'),
          'notes'        => $l->notes,
          'active'       => $l->active_count,
      ]));

      if ($l->history_count > 0) {
          $delete = '<button type="button" class="btn sm" disabled title="Has order history. Set stock to 0 to hide it from buyers instead.">Delete</button>';
      } else {
          $delete = '<form method="POST" action="' . e(route('coop.inventory.destroy', $l)) . '" data-once style="display:inline">'
                  . csrf_field() . method_field('DELETE')
                  . '<button type="submit" class="btn sm danger" data-confirm-title="Delete this listing?" data-confirm-label="Delete listing" data-confirm-details="' . e(json_encode([['Produce', $l->name], ['Stock', number_format($l->stock_kg) . ' kg'], ['Price', '₱' . number_format($l->price_per_kg, 2) . ' / kg']], JSON_UNESCAPED_UNICODE)) . '" data-confirm="' . e('“' . $l->name . '” will be removed from the marketplace. This can\'t be undone.') . '">Delete</button></form>';
      }

      $status = $l->stock_kg < 1 ? '~err|Out of stock' : ($l->isLowStock() ? '~warn|Low stock' : '~ok|In stock');
      $lock   = $l->active_count > 0 ? '<br><small class="muted">🔒 ' . $l->active_count . ' active ' . ($l->active_count === 1 ? 'order' : 'orders') . '</small>' : '';
      $imgUrl = e(\App\Support\ProduceMedia::imageUrl($l->name, $l->category, $l->photo_path ?? null));
      $thumb  = '<img src="' . $imgUrl . '" alt="' . e($l->name) . '" class="product-thumb-img" loading="lazy">';

      return [
          '!<span class="product-cell"><span class="product-thumb">' . $thumb . '</span><span><b>' . e($l->name) . '</b>' . $lock . '</span></span>',
          $l->category,
          number_format($l->stock_kg) . ' kg',
          '₱' . number_format($l->price_per_kg, 2),
          $status,
          '!<button type="button" class="btn sm" data-modal="addProduce" data-produce="' . $payload . '">Edit listing</button> ' . $delete,
      ];
  })->all();
@endphp
<section class="card">
  <div class="toolbar">
    <input id="invSearch" placeholder="Search produce or category..." aria-label="Search inventory">
    <select id="invCat" aria-label="Category"><option value="">All categories</option>@foreach($categories as $c)<option>{{ $c }}</option>@endforeach</select>
    <select id="invStatus" aria-label="Stock status"><option value="">All stock status</option><option>In stock</option><option>Low stock</option><option>Out of stock</option></select>
  </div>
  @if($listings->isEmpty())
    <p class="muted center">No produce listings yet. Click “Add new produce” to create your first one. Buyers will see it in the marketplace as soon as it has stock.</p>
  @else
    @include('partials.table',['id'=>'inv','head'=>['Produce / lot','Category','Available stock','Price / kg','Stock status','Action'],'rows'=>$rows])
    <p class="muted small" style="margin-top:8px">🔒 Lots with active orders have a locked name, category and price. Lots with order history can't be deleted; set stock to 0 to hide them.</p>
  @endif
</section>

<div class="modal" id="addProduce"><div class="box"><h3 id="produceTitle">Add produce listing</h3>
<div class="alert err" id="lockNote" hidden></div>
@if($errors->any())
  <div class="alert err" id="formErrors">{{ $errors->first() }}</div>
@endif
<form id="produceForm" class="form-grid" method="POST" action="{{ route('coop.inventory.store') }}" data-store-action="{{ route('coop.inventory.store') }}" enctype="multipart/form-data" data-once>
@csrf
<input type="hidden" name="_method" value="PATCH" id="produceMethod" disabled>
<input type="hidden" name="listing_id" id="produceId" disabled>
<label class="full">Produce name<input name="name" value="{{ old('name') }}" required maxlength="100" placeholder="e.g. Sweet Potato"></label>
<label>Category<select name="category" required>@foreach($categories as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach</select></label>
<label>Stock available (kg)<input name="stock_kg" type="number" min="0" step="1" value="{{ old('stock_kg') }}" required placeholder="0"></label>
<label>Price per kg (₱)<input name="price_per_kg" type="number" min="0.01" step=".01" value="{{ old('price_per_kg') }}" required placeholder="0.00"></label>
<label>Harvest date<input name="harvest_date" type="date" value="{{ old('harvest_date') }}"></label>
<label class="full">Product photo (optional)
  <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
  <small class="muted">Optional — leave empty to automatically use a matching or category default photo.</small>
</label>
<label class="full">Listing notes<textarea name="notes" rows="2" maxlength="500" placeholder="Quality grade, packaging or delivery notes">{{ old('notes') }}</textarea></label>
<div class="full actions"><button type="submit" class="btn primary">Save produce listing</button><button type="button" class="btn" data-close>Cancel</button></div>
</form></div></div>
@endsection
@push('scripts')
<script>
(() => {
  const form = document.getElementById('produceForm');
  const title = document.getElementById('produceTitle');
  const method = document.getElementById('produceMethod');
  const idField = document.getElementById('produceId');
  const note = document.getElementById('lockNote');
  const modal = document.getElementById('addProduce');
  const locked = ['name', 'category', 'price_per_kg'].map(n => form.elements[n]);

  const resetBusyState = () => {
    delete form.dataset.submitted;
    form.querySelectorAll('button[type="submit"]').forEach(btn => {
      btn.disabled = false;
      btn.classList.remove('is-busy');
    });
  };

  const setLocked = (isLocked, active = 0) => {
    locked.forEach(el => { el.disabled = isLocked; });
    note.hidden = !isLocked;
    if (isLocked) note.textContent = `This listing has ${active} active order${active === 1 ? '' : 's'}, so its name, category and price are locked. You can still update stock, harvest date and notes.`;
  };

  const configure = (p) => {
    form.reset();
    resetBusyState();
    form.action = form.dataset.storeAction;
    method.disabled = true; idField.disabled = true;
    title.textContent = 'Add produce listing';
    setLocked(false);
    if (!p) return;
    form.action = p.action;
    method.disabled = false; idField.disabled = false; idField.value = p.id;
    title.textContent = 'Edit produce listing';
    ['name', 'category', 'stock_kg', 'price_per_kg'].forEach(k => { form.elements[k].value = p[k]; });
    form.elements['harvest_date'].value = p.harvest_date || '';
    form.elements['notes'].value = p.notes || '';
    setLocked(p.active > 0, p.active);
  };

  document.querySelectorAll('[data-modal="addProduce"]').forEach(btn =>
    btn.addEventListener('click', () => configure(btn.dataset.produce ? JSON.parse(btn.dataset.produce) : null)));

  const rows = [...document.querySelectorAll('#inv tbody tr')];
  const q = document.getElementById('invSearch'), cat = document.getElementById('invCat'), st = document.getElementById('invStatus');
  const apply = () => {
    const text = q.value.trim().toLowerCase();
    rows.forEach(r => {
      r.hidden = !(
        (!text || r.textContent.toLowerCase().includes(text)) &&
        (!cat.value || r.cells[1].textContent.trim() === cat.value) &&
        (!st.value || r.cells[4].textContent.trim().toLowerCase() === st.value.toLowerCase())
      );
    });
  };
  [q, cat, st].forEach(el => el.addEventListener('input', apply));

  @if($errors->any() && old('name') !== null)
  (() => {
    const old = @json(old());
    const editBtn = old.listing_id ? [...document.querySelectorAll('[data-produce]')].find(b => JSON.parse(b.dataset.produce).id == old.listing_id) : null;
    configure(editBtn ? JSON.parse(editBtn.dataset.produce) : null);
    ['name', 'category', 'stock_kg', 'price_per_kg', 'harvest_date', 'notes'].forEach(k => {
      if (old[k] !== undefined && old[k] !== null && !form.elements[k].disabled) form.elements[k].value = old[k];
    });
    modal.classList.add('open');
  })();
  @endif
})();
</script>
@endpush