@extends('layouts.app')

@section('title', 'Verification')
@section('subtitle', 'Review cooperative and institutional registrations before granting platform access.')
@section('crumb', 'Verification & Registry Oversight')
@section('heading', 'Verification & Registry Oversight')

@section('actions')
    <button class="btn">Export Directory (CSV)</button>
@endsection

@section('content')
<div class="card">
    <div class="tabs" data-filter="#reg">
        <button class="on" data-val="">All</button>
        <button data-val="Pending">Pending</button>
        <button data-val="Verified">Verified</button>
    </div>

    @include('partials.table', [
        'id' => 'reg',
        'head' => ['Organization', 'Type', 'Reg No.', 'Status', 'Action'],
        'rows' => [
            [
                'Surigao Agri-Coop (SACON)',
                'Cooperative',
                '9520-CAR-102',
                '~warn|Pending',
                '!<button class="btn sm good" data-confirm="Approve accreditation?" data-done>Approve</button> <button class="btn sm danger" data-confirm="Reject?" data-done>Reject</button>'
            ],
            [
                'Placer Coconut Growers Org',
                'Cooperative',
                '8411-CAR-041',
                '~warn|Pending',
                '!<button class="btn sm good" data-confirm="Approve accreditation?" data-done>Approve</button> <button class="btn sm danger" data-confirm="Reject?" data-done>Reject</button>'
            ],
            [
                'DepEd Surigao City',
                'Institutional Buyer',
                'GOV-0021',
                '~ok|Verified',
                '—'
            ],
            [
                'Madrid Agrarian Coop',
                'Cooperative',
                '9520-CAR-077',
                '~ok|Verified',
                '—'
            ],
        ]
    ])
</div>
@endsection
