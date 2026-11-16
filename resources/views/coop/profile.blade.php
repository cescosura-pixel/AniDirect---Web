@extends('layouts.app')
@section('title','Cooperative Profile')@section('crumb','Account Settings')@section('heading','Cooperative Profile & Account Settings')
@section('subtitle','Manage cooperative registration, contact details and authorized account information.')
@section('content')
<div class="settings-layout">
  <aside class="settings-nav"><b>PROFILE SETTINGS</b><a class="selected" href="#cooperative">Cooperative information</a><a href="#contact">Contact details</a><a href="#bank">Bank & settlement</a><a href="#security">Security & access</a></aside>
  <div class="settings-content">
    <section class="card" id="cooperative"><h3>Cooperative information</h3><p class="muted small" style="margin:-7px 0 15px">Official details associated with your CDA registration.</p>
      <form class="form-grid" onsubmit="event.preventDefault();alert('Cooperative profile saved (demo).')">
        <label class="full">Registered cooperative name<input value="Madrid Agrarian Reform Cooperative"></label>
        <label>CDA registration number<input value="9520-CAR-102"></label><label>Organization type<select><option>Agrarian Reform Cooperative</option><option>Multi-purpose Cooperative</option></select></label>
        <label>Cooperative manager<input value="{{ auth()->user()->name }}"></label><label>Year established<input value="2012"></label>
        <label class="full">Registered business address<input value="Madrid, Surigao del Sur, Philippines"></label>
        <div class="full actions"><button class="btn primary">Save changes</button></div>
      </form>
    </section>
    <section class="card" id="contact"><h3>Contact information</h3><form class="form-grid" onsubmit="event.preventDefault();alert('Contact details saved (demo).')"><label>Official email<input type="email" value="{{ auth()->user()->email }}"></label><label>Mobile number<input value="+63 9XX XXX XXXX"></label><label class="full">Warehouse / delivery location<input value="Madrid Cooperative Warehouse, Surigao del Sur"></label><div class="full actions"><button class="btn primary">Update contact details</button></div></form></section>
    <section class="card" id="bank"><h3>Bank & settlement account</h3><div class="list-item"><span><b>Settlement account</b><br><small class="muted">Account verification status</small></span><span class="badge warn">Pending verification</span></div><button class="btn">Update bank information</button></section>
  </div>
</div>
@endsection
