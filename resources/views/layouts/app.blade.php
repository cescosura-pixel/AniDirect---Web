<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#102d39">
<title>@yield('title') · AniDirect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="portal">
@php
  $u = auth()->user(); $role = $u->role;
  $tag = ['coop' => 'COOPERATIVE MANAGER', 'buyer' => 'INSTITUTIONAL BUYER', 'admin' => 'SYSTEM ADMINISTRATION'][$role];
  $navs = [
    'coop' => [
      ['section'=>'WORKSPACE','items'=>['dashboard'=>['▦','Dashboard'],'inventory'=>['▤','Produce Inventory'],'planner'=>['▦','Harvest Planner'],'orders'=>['⇄','Orders']]],
      ['section'=>'INSIGHTS & SETTINGS','items'=>['sales'=>['⌁','Sales Analytics'],'market'=>['⌖','Market Intelligence'],'profile'=>['⚙','Cooperative Profile']]],
    ],
    'buyer' => [
      ['section'=>'PROCUREMENT','items'=>['dashboard'=>['▦','Dashboard'],'marketplace'=>['▧','Marketplace'],'orders'=>['⇄','Purchase Orders'],'contracts'=>['▤','Supply Agreements']]],
      ['section'=>'FINANCE & SETTINGS','items'=>['ledger'=>['₱','Budget Ledger'],'profile'=>['⚙','Profile & Settings']]],
    ],
    'admin' => [
      ['section'=>'OVERSIGHT','items'=>['dashboard'=>['▦','Platform Overview'],'verification'=>['✓','Verification'],'pricing'=>['₱','Regional Price Caps']]],
      ['section'=>'SYSTEM MANAGEMENT','items'=>['audit'=>['◈','Compliance Audits'],'claims'=>['⚑','Dispute Resolution'],'users'=>['♙','User Management'],'logs'=>['⌁','Security Logs']]],
    ],
  ];
@endphp
<header class="topbar">
  <button class="burger" id="burger" aria-label="Open navigation" aria-expanded="false">☰</button>
  <a class="brand" href="{{ route($role.'.dashboard') }}"><span class="brand-mark">A</span><span class="brand-name">AniDirect</span><span class="brand-divider"></span><span class="brand-role">{{ $tag }}</span></a>
  <div class="top-right">
    <div class="system-state"><i></i>{{ $role === 'admin' ? 'SYSTEM OPERATIONAL' : 'SECURE PORTAL' }}</div>
    <div class="dd">
      <button class="icon-button bell" data-dd="notif" aria-label="Notifications">♧<span class="notification-dot"></span></button>
      <div class="dd-menu" id="notif"><div class="dropdown-title">Notifications <span class="badge info">3 new</span></div><p><b>New procurement order</b><small>DepEd Misamis Oriental · 2 min ago</small></p><p><b>Dispatch status updated</b><small>Order ORD-2025-084 · 16 min ago</small></p><p><b>Regional price cap updated</b><small>Market intelligence · 1 hour ago</small></p></div>
    </div>
    <div class="account">
      <span class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
      <span class="account-copy"><b>{{ $u->name }}</b><small>{{ $u->organization ?? \App\Models\User::ROLES[$role] }}</small></span>
    </div>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn logout" title="Log out"><span>↪</span><span class="logout-label">Log out</span></button></form>
  </div>
</header>
<div class="shell">
  <aside class="side" id="side">
    <div class="side-context"><span class="side-overline">YOUR WORKSPACE</span><b>{{ $tag }}</b><small>Manage your AniDirect account</small></div>
    @foreach($navs[$role] as $group)
      <div class="nav-group">
        <div class="nav-heading">{{ $group['section'] }}</div>
        @foreach($group['items'] as $r => [$ic, $label])
          <a href="{{ route($role.'.'.$r) }}" class="{{ request()->routeIs($role.'.'.$r) ? 'active' : '' }}"><span class="nav-icon">{{ $ic }}</span><span>{{ $label }}</span>@if(request()->routeIs($role.'.'.$r))<i class="active-indicator"></i>@endif</a>
        @endforeach
      </div>
    @endforeach
    <div class="sidebar-bottom"><div class="help-card"><span class="help-icon">?</span><b>Need assistance?</b><small>Visit the help center for guidance.</small><a href="mailto:support@anidirect.ph">Contact support ↗</a></div><div class="sidebar-foot">AniDirect · Secure Agricultural Network<br>© {{ date('Y') }} All rights reserved</div></div>
  </aside>
  <div class="scrim" id="scrim"></div>
  <main class="main">
    @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
    @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
    <div class="page-meta"><div class="crumb"><span>Home</span><span class="crumb-sep">/</span><b>@yield('crumb', 'Overview')</b></div><span class="page-date">CARAGA REGION <i></i> PHILIPPINES</span></div>
    <div class="head"><div class="page-title-wrap"><h1>@yield('heading')</h1><p class="page-subtitle">@yield('subtitle')</p></div><div class="actions">@yield('actions')</div></div>
    @yield('content')
    <footer class="page-footer"><span>© {{ date('Y') }} AniDirect · Direct Agricultural Procurement Platform</span><span>Built for transparent, trusted local sourcing</span></footer>
  </main>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
