@extends('layouts.app')

@section('title', 'Claims')
@section('crumb', 'Operations Control')
@section('heading', 'Dispute Resolution & Operational Mediation')
@section('subtitle', 'Review delivery disputes, coordinate mediation and document case outcomes.')

@section('actions')
<button class="btn primary" data-modal="dsp">Log New Dispute Incident</button>
@endsection

@section('content')
<div class="card">
    @include('partials.table', [
        'head' => ['Case', 'Parties', 'Issue', 'Status', 'Action'],
        'rows' => [
            [
                'DSP-2026-08',
                'DepEd ↔ Surigao Coop',
                'Short delivery (80 kg)',
                '~err|Open',
                '!<button class="btn sm">Investigate</button>',
            ],
            [
                'DSP-2026-07',
                'LGU ↔ Mainit MPC',
                'Quality rejection',
                '~warn|Mediation',
                '!<button class="btn sm">Investigate</button>',
            ],
            [
                'DSP-2026-05',
                'DepEd ↔ Placer',
                'Late dispatch',
                '~ok|Resolved',
                '—',
            ],
        ],
    ])
</div>

<div class="modal" id="dsp">
    <div class="box">
        <h3>Log New Dispute Incident</h3>

        <form class="form-grid"
              onsubmit="event.preventDefault(); this.closest('.modal').classList.remove('open')">

            <label>
                PO Number
                <input required>
            </label>

            <label>
                Type
                <select>
                    <option>Short delivery</option>
                    <option>Quality</option>
                    <option>Pricing</option>
                </select>
            </label>

            <label class="full">
                Description
                <textarea rows="3"></textarea>
            </label>

            <div class="full actions">
                <button class="btn primary">Submit</button>
                <button type="button" class="btn" data-close>Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
