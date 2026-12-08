@extends('layouts.app')

@section('title', 'Marketplace')
@section('crumb', 'Produce Sourcing')
@section('heading', 'Direct Agricultural Micro-Procurement Marketplace')
@section('subtitle', 'Browse available produce from verified local cooperatives and build your procurement requisition.')

@section('content')
@if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
@foreach($notices as $n)<div class="alert err">{{ $n }}</div>@endforeach
<div class="alert err" id="zeroQtyAlert" hidden>One or more items have quantity set to 0 kg. Click “Update quantities” to remove 0-kg items or enter at least 1 kg before placing an order.</div>

{{-- ===== Requisition (cart) ===== --}}
<section class="card" id="requisition" style="margin-bottom:16px">
  <h3>Your requisition @if($lines->count())<span class="badge info">{{ $lines->count() }} {{ $lines->count() === 1 ? 'item' : 'items' }}</span>@endif</h3>

  @if($lines->isEmpty())
    <p class="muted small" style="margin:8px 0 2px">Nothing here yet. Enter a quantity on any produce card below and click “Add to requisition”.</p>
  @else
    <form id="reqForm" method="POST" action="{{ route('buyer.cart.update') }}" data-once>
      @csrf
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Produce</th><th>Cooperative</th><th>Price / kg</th><th>Quantity (kg)</th><th>Subtotal</th><th></th></tr></thead>
          <tbody>
          @foreach($lines as $line)
            @php $l = $line['listing']; @endphp
            <tr>
              <td><b>{{ $l->name }}</b></td>
              <td>{{ $l->owner->organization ?? $l->owner->name }}</td>
              <td>₱{{ number_format($l->price_per_kg, 2) }}</td>
              <td>
                <input type="number" class="req-qty-input" name="qty[{{ $l->id }}]" value="{{ $line['qty'] }}" min="0" max="{{ $l->stock_kg }}" step="1"
                       style="width:100px" aria-label="Quantity of {{ $l->name }} in kg">
                <small class="muted">max {{ number_format($l->stock_kg) }}</small>
              </td>
              <td>₱{{ number_format($line['qty'] * (float) $l->price_per_kg, 2) }}</td>
              <td><button type="submit" form="rm-{{ $l->id }}" class="btn sm danger" data-confirm-title="Remove item?" data-confirm-label="Remove"
                          data-confirm="{{ $l->name }} will be removed from your requisition.">Remove</button></td>
            </tr>
          @endforeach
          </tbody>
          <tfoot><tr><td colspan="4" style="text-align:right"><b>Total</b></td><td colspan="2"><b>₱{{ number_format($total, 2) }}</b></td></tr></tfoot>
        </table>
      </div>

      @if($lines->pluck('listing.user_id')->unique()->count() > 1)
        <p class="muted small" style="margin:8px 0">Your items come from {{ $lines->pluck('listing.user_id')->unique()->count() }} cooperatives, so one order will be created for each.</p>
      @endif

      <div class="form-grid" style="margin-top:12px">
        <label>Delivery date
          <input type="date" name="delivery_date" min="{{ $minDate }}" value="{{ old('delivery_date') }}" required>
        </label>
        <label>Order notes (optional)
          <input name="notes" maxlength="500" value="{{ old('notes') }}" placeholder="Delivery address, receiving hours, packaging">
        </label>
      </div>

      <div class="actions" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
        <button type="submit" id="placeOrderBtn" class="btn primary" formaction="{{ route('buyer.cart.checkout') }}"
                data-confirm-title="Place this order?" data-confirm-label="Place order"
                data-confirm-details="{{ json_encode(array_merge(
                    $lines->map(fn ($x) => [$x['listing']->name . ' · ' . number_format($x['qty']) . ' kg', '₱' . number_format($x['qty'] * (float) $x['listing']->price_per_kg, 2)])->all(),
                    [['Total', '₱' . number_format($total, 2)]]
                ), JSON_UNESCAPED_UNICODE) }}"
                data-confirm="The cooperative will review it and the stock is reserved for you. You can still cancel while it is pending.">Place order</button>
        <button type="submit" class="btn">Update quantities</button>
        <button type="submit" class="btn danger" form="clearReq" data-confirm-title="Clear requisition?" data-confirm-label="Clear all"
                data-confirm="Everything will be removed from your requisition.">Clear all</button>
      </div>
      <p class="muted small" style="margin-top:8px">Prices are confirmed at checkout. Set a quantity to 0 and click “Update quantities” to remove an item.</p>
    </form>

    <form id="clearReq" method="POST" action="{{ route('buyer.cart.clear') }}">@csrf @method('DELETE')</form>
    @foreach($lines as $line)
      <form id="rm-{{ $line['listing']->id }}" method="POST" action="{{ route('buyer.cart.remove', $line['listing']) }}">@csrf @method('DELETE')</form>
    @endforeach
  @endif
</section>

{{-- ===== Catalog ===== --}}
<div class="toolbar market-toolbar">
    <input placeholder="Search produce, commodity or cooperative..." data-search="#mk">

    <select data-cards="#mk" aria-label="Category">
        <option value="">All categories</option>
        @foreach(\App\Models\ProduceListing::CATEGORIES as $c)<option>{{ $c }}</option>@endforeach
    </select>
</div>

@if($listings->isEmpty())
  <div class="card" style="text-align:center;padding:34px 12px">
    <b>No produce is available right now</b>
    <p class="muted small" style="margin-top:6px">Cooperatives haven't listed any in-stock produce yet. Please check back soon.</p>
  </div>
@else
<div class="cards" id="mk">
    @php $emoji = ['Fruits' => '🍌', 'Root Crops' => '🥔', 'Vegetables' => '🥕']; @endphp
    @foreach($listings as $l)
        @php $inCart = $cart[$l->id] ?? 0; $left = $l->stock_kg - $inCart; @endphp
        <article class="card produce-card item" data-cat="{{ $l->category }}">
            <div class="produce-art">
                <span class="produce-category">{{ $l->category }}</span>
                <img src="{{ \App\Support\ProduceMedia::imageUrl($l->name, $l->category, $l->photo_path) }}"
                     alt="{{ $l->name }}"
                     class="produce-photo"
                     loading="lazy">
                <small>VERIFIED COOPERATIVE</small>
            </div>

            <div class="produce-info">
                <h3>{{ $l->name }}</h3>
                <p class="muted small">{{ $l->owner->organization ?? $l->owner->name }}</p>
                <p class="muted small">
                    @if($l->harvest_date)Harvest {{ $l->harvest_date->format('d M Y') }}@endif
                    @if($l->notes) · {{ $l->notes }}@endif
                </p>

                <div class="produce-meta">
                    <span><small>AVAILABLE STOCK</small><b>{{ number_format($l->stock_kg) }} kg</b></span>
                    <span><small>UNIT PRICE</small><b class="price">₱{{ number_format($l->price_per_kg, 2) }} / kg</b></span>
                </div>

                @if($inCart)<p class="small" style="color:var(--teal-dark);font-weight:700;margin:6px 0">In requisition: {{ number_format($inCart) }} kg</p>@endif

                @if($left < 1)
                    <button type="button" class="btn block sm" disabled>Maximum quantity in requisition</button>
                @else
                    <form method="POST" action="{{ route('buyer.cart.add', $l) }}" data-once style="display:flex;gap:6px">
                        @csrf
                        <input type="number" name="quantity_kg" min="1" max="{{ $left }}" step="1" required placeholder="kg"
                               style="width:90px" aria-label="Quantity of {{ $l->name }} in kg">
                        <button type="submit" class="btn primary sm" style="flex:1">＋ Add to requisition</button>
                    </form>
                    <small class="muted">You can add up to {{ number_format($left) }} kg</small>
                @endif
            </div>
        </article>
    @endforeach
</div>
@endif
@endsection

@push('scripts')
<script>
(() => {
  const form = document.getElementById('reqForm');
  const placeBtn = document.getElementById('placeOrderBtn');
  const alertBox = document.getElementById('zeroQtyAlert');
  if (!form || !placeBtn || !alertBox) return;

  const hasInvalidQty = () => [...form.querySelectorAll('.req-qty-input')].some(input => {
    const val = Number(input.value);
    return !Number.isFinite(val) || val < 1;
  });

  const syncAlert = () => {
    alertBox.hidden = !hasInvalidQty();
  };

  form.addEventListener('input', event => {
    if (event.target.classList.contains('req-qty-input')) syncAlert();
  });

  placeBtn.addEventListener('click', event => {
    if (hasInvalidQty()) {
      event.preventDefault();
      event.stopImmediatePropagation();
      alertBox.hidden = false;
      alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  }, true);
})();
</script>
@endpush