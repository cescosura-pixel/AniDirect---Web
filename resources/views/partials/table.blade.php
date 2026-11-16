{{-- @include('partials.table', ['id'=>'t1','head'=>[...],'rows'=>[[...]]]) ; cell "~ok|Label" = badge, "!<html>" = raw html --}}
<div class="tbl-wrap">
<table class="tbl" id="{{ $id ?? 'tbl' }}">
  <thead><tr>@foreach($head as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
  <tbody>
  @foreach($rows as $row)
    <tr>@foreach($row as $c)<td>
      @if(is_string($c) && str_starts_with($c, '~')) @php [$t, $l] = explode('|', substr($c, 1), 2); @endphp <span class="badge {{ $t }}">{{ $l }}</span>
      @elseif(is_string($c) && str_starts_with($c, '!')) {!! substr($c, 1) !!}
      @else {{ $c }} @endif
    </td>@endforeach</tr>
  @endforeach
  </tbody>
</table>
</div>
