@extends('layouts.app')
@section('title','Harvest Planner')@section('crumb','Harvest Planning')@section('heading','Planned Harvest & Crop Forecast')
@section('subtitle','Schedule planting activity, forecast yields and prepare upcoming harvest batches.')
@section('actions')<button class="btn primary" type="button" data-modal="plan">＋ Plan harvest batch</button>@endsection
@section('content')
<div class="grid">
  <section class="card">
    <div class="calendar-head"><div><h3>October 2026</h3><small class="muted">Harvest calendar · Cooperative schedule</small></div><div class="actions"><button class="btn sm" type="button" aria-label="Previous month">‹</button><button class="btn sm" type="button">Today</button><button class="btn sm" type="button" aria-label="Next month">›</button></div></div>
    <div class="calendar">
      @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)<div class="calendar-day-name">{{ $day }}</div>@endforeach
      @for($d=27;$d<=30;$d++)<div class="calendar-cell muted-cell"><small>{{ $d }}</small></div>@endfor
      @for($d=1;$d<=31;$d++)
        <div class="calendar-cell {{ $d===7 ? 'today' : '' }}"><small>{{ $d }}</small>
          @if($d===12)<span class="event green">Sweet Potato · 1.8t</span>@endif
          @if($d===18)<span class="event teal">Saba Banana · 3.2t</span>@endif
          @if($d===23)<span class="event gold">Carrots · 1.2t</span>@endif
        </div>
      @endfor
    </div>
    <div class="chart-legend"><span>● Harvest date</span><span>● Growing / monitoring</span><span>● Planned activity</span></div>
  </section>
  <section class="card">
    <h3>Upcoming harvest batches</h3>
    <div class="list-item"><span><b>Sweet Potato · Batch 4</b><br><small class="muted">2.0 ha · Est. 1,800 kg</small></span><span class="badge info">Oct 12</span></div>
    <div class="list-item"><span><b>Saba Banana · Batch B3</b><br><small class="muted">4.5 ha · Est. 3,200 kg</small></span><span class="badge ok">Oct 18</span></div>
    <div class="list-item"><span><b>Carrots · Batch 2</b><br><small class="muted">1.1 ha · Est. 1,200 kg</small></span><span class="badge warn">Oct 23</span></div>
    <div class="list-item"><span><b>Cassava · Batch B</b><br><small class="muted">3.2 ha · Est. 4,000 kg</small></span><span class="badge info">Nov 05</span></div>
  </section>
</div>
<section class="card" style="margin-top:14px">
  <h3>Harvest forecast summary</h3>
  @include('partials.table',['head'=>['Crop / batch','Planted area','Estimated yield','Target harvest','Growth stage'],'rows'=>[
    ['Sweet Potato Batch 4','2.0 ha','1,800 kg','12 Oct 2026','~info|Late vegetative'],
    ['Saba Banana B3','4.5 ha','3,200 kg','18 Oct 2026','~ok|Harvest ready'],
    ['Cassava Batch B','3.2 ha','4,000 kg','05 Nov 2026','~warn|Growing'],
    ['Carrots Batch 2','1.1 ha','1,200 kg','23 Oct 2026','~warn|Growing'],
  ]])
</section>
<div class="modal" id="plan">
  <div class="box">
    <h3>Plan harvest batch</h3>
    <form class="form-grid" id="planHarvestForm" onsubmit="event.preventDefault();this.reset();this.closest('.modal').classList.remove('open')">
      <label class="full">Crop / batch name<input required placeholder="e.g. Sweet Potato Batch 5"></label>
      <label>Planted area (ha)<input type="number" min="0.1" step=".1" required></label>
      <label>Estimated yield (kg)<input type="number" min="1" required></label>
      <label class="full">Target harvest date<input type="date" required></label>
      <div class="full actions">
        <button class="btn primary">Save harvest plan</button>
        <button type="button" class="btn" data-close onclick="document.getElementById('planHarvestForm').reset()">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection