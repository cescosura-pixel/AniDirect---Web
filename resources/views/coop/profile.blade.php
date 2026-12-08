@extends('layouts.app')
@section('title','Cooperative Profile')@section('crumb','Account Settings')@section('heading','Cooperative Profile & Account Settings')
@section('subtitle','Manage cooperative registration, contact details and authorized account information.')
@section('content')
<div id="profileNotice" class="alert ok" style="display:none;margin-bottom:14px" role="status"></div>
<div class="settings-layout">
  <aside class="settings-nav">
    <b>PROFILE SETTINGS</b>
    <a class="selected" href="#cooperative">Cooperative information</a>
    <a href="#contact">Contact details</a>
    <a href="#bank">Bank & settlement</a>
  </aside>
  <div class="settings-content">
    <section class="card" id="cooperative">
      <h3>Cooperative information</h3>
      <p class="muted small" style="margin:-7px 0 15px">Official details associated with your CDA registration.</p>
      <form class="form-grid" onsubmit="event.preventDefault();showProfileNotice('Cooperative details updated in preview mode.')">
        <label class="full">Registered cooperative name<input required value="Madrid Agrarian Reform Cooperative"></label>
        <label>CDA registration number<input required value="9520-CAR-102"></label>
        <label>Organization type<select><option>Agrarian Reform Cooperative</option><option>Multi-purpose Cooperative</option></select></label>
        <label>Cooperative manager<input required value="{{ auth()->user()->name }}"></label>
        <label>Year established<input type="number" min="1900" max="2026" value="2012"></label>
        <label class="full">Registered business address<input required value="Madrid, Surigao del Sur, Philippines"></label>
        <div class="full actions"><button class="btn primary">Save changes</button></div>
      </form>
    </section>
    <section class="card" id="contact">
      <h3>Contact information</h3>
      <form class="form-grid" onsubmit="event.preventDefault();showProfileNotice('Contact details updated in preview mode.')">
        <label>Official email<input type="email" required value="{{ auth()->user()->email }}"></label>
        <label>Mobile number<input value="+63 9XX XXX XXXX"></label>
        <label class="full">Warehouse / delivery location<input value="Madrid Cooperative Warehouse, Surigao del Sur"></label>
        <div class="full actions"><button class="btn primary">Update contact details</button></div>
      </form>
    </section>
    <section class="card" id="bank">
      <h3>Bank & settlement account</h3>
      <div class="list-item">
        <span><b>Settlement account</b><br><small class="muted">Account verification status</small></span>
        <span class="badge warn">Pending verification</span>
      </div>
      <button type="button" class="btn" onclick="showProfileNotice('Bank settlement editing will be available once payout details are enabled.')">Update bank information</button>
    </section>
  </div>
</div>
@endsection
@push('scripts')
<script>
function showProfileNotice(msg) {
  const el = document.getElementById('profileNotice');
  if (!el) return;
  el.textContent = msg;
  el.style.display = '';
  el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>
@endpush