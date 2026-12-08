@extends('layouts.app')
@section('title','Profile & Settings')@section('crumb','Account Settings')@section('heading','Institutional Profile & Procurement Settings')
@section('subtitle','Maintain your agency information, authorized signatories and procurement preferences.')
@section('content')
<div id="buyerProfileNotice" class="alert ok" style="display:none;margin-bottom:14px" role="status"></div>
<div class="settings-layout">
  <aside class="settings-nav">
    <b>ACCOUNT SETTINGS</b>
    <a class="selected" href="#agency">Agency information</a>
    <a href="#procurement">Procurement settings</a>
    <a href="#signatory">Authorized signatories</a>
  </aside>
  <div class="settings-content">
    <section class="card" id="agency">
      <h3>Institutional profile</h3>
      <form class="form-grid" onsubmit="event.preventDefault();showBuyerProfileNotice('Institutional profile updated in preview mode.')">
        <label class="full">Agency / institution name<input value="DepEd Division of Surigao City"></label>
        <label>Agency budget code<input value="SBFP-FY2026"></label>
        <label>Institution type<select><option>Government agency</option><option>Local government unit</option></select></label>
        <label>Authorized signatory<input value="{{ auth()->user()->name }}"></label>
        <label>Official email<input type="email" value="{{ auth()->user()->email }}"></label>
        <label class="full">Receiving facility<input value="Division Warehouse, Surigao City"></label>
        <div class="full actions"><button class="btn primary">Save institutional profile</button></div>
      </form>
    </section>
    <section class="card" id="procurement">
      <h3>Procurement preferences</h3>
      <form class="form-grid" onsubmit="event.preventDefault();showBuyerProfileNotice('Procurement preferences updated in preview mode.')">
        <label>Default procurement program<select><option>School-Based Feeding Program</option><option>Local Food Procurement</option></select></label>
        <label>Fiscal year<select><option>FY 2026</option><option>FY 2027</option></select></label>
        <label class="full">Default delivery address<input value="Division Warehouse, Surigao City"></label>
        <div class="full actions"><button class="btn primary">Save preferences</button></div>
      </form>
    </section>
    <section class="card" id="signatory">
      <h3>Authorized signatories</h3>
      <div class="list-item">
        <span><b>{{ auth()->user()->name }}</b><br><small class="muted">Primary procurement signatory</small></span>
        <span class="badge ok">Active</span>
      </div>
      <button type="button" class="btn" onclick="showBuyerProfileNotice('Signatory management will be available once multi-user agency roles are enabled.')">Manage authorized users</button>
    </section>
  </div>
</div>
@endsection
@push('scripts')
<script>
function showBuyerProfileNotice(msg) {
  const el = document.getElementById('buyerProfileNotice');
  if (!el) return;
  el.textContent = msg;
  el.style.display = '';
  el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>
@endpush