{{--
  Shared transaction dialogs. Included once by layouts/app.blade.php.

  1) #confirmModal  - the confirmation dialog. Any button with data-confirm opens it (see public/js/app.js).
       data-confirm="Message"                    required: the question
       data-confirm-title="Accept this order?"   optional (default: "Please confirm" / "Are you sure?")
       data-confirm-label="Accept order"         optional (default: the button's own text)
       data-confirm-variant="good|danger|primary" optional (default: from the button's .good / .danger class)
       data-confirm-details='[["Order","ORD-1"]]' optional: summary rows shown in the dialog
  2) #receiptModal  - the "transaction complete" receipt, opened by session('receipt') (App\Support\Receipt).
--}}
<div class="modal" id="confirmModal" role="alertdialog" aria-modal="true" aria-labelledby="cfTitle" aria-describedby="cfMsg">
  <div class="box tx-box">
    <div class="tx-icon" id="cfIcon" aria-hidden="true">?</div>
    <h3 id="cfTitle">Please confirm</h3>
    <p class="tx-msg" id="cfMsg"></p>
    <dl class="tx-rows" id="cfRows" hidden></dl>
    <div class="tx-actions">
      <button type="button" class="btn" id="cfCancel" data-close>Go back</button>
      <button type="button" class="btn primary" id="cfOk">Confirm</button>
    </div>
  </div>
</div>

@php $receipt = session('receipt'); @endphp
@if(is_array($receipt))
  <div class="modal open" id="receiptModal" role="dialog" aria-modal="true" aria-labelledby="rcTitle" aria-describedby="rcMsg">
    <div class="box tx-box">
      <div class="tx-icon {{ ($receipt['tone'] ?? 'ok') === 'ok' ? '' : 'danger' }}" aria-hidden="true">{{ ($receipt['tone'] ?? 'ok') === 'ok' ? '✓' : '!' }}</div>
      <h3 id="rcTitle">{{ $receipt['title'] ?? 'Done' }}</h3>
      <p class="tx-msg" id="rcMsg">{{ $receipt['message'] ?? '' }}</p>
      @if(!empty($receipt['rows']))
        <dl class="tx-rows">
          @foreach($receipt['rows'] as [$label, $value])
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
          @endforeach
        </dl>
      @endif
      <div class="tx-actions">
        @if(!empty($receipt['link']))<a class="btn" href="{{ $receipt['link']['url'] }}">{{ $receipt['link']['label'] }}</a>@endif
        <button type="button" class="btn primary" id="rcDone" data-close autofocus>Done</button>
      </div>
    </div>
  </div>
@endif
