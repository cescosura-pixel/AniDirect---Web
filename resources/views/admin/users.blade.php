@extends('layouts.app')

@section('title', 'Users')
@section('crumb', 'Platform Security')
@section('heading', 'Administrative Access Control & Role Management')
@section('subtitle', 'Manage platform accounts, role permissions and access. Admin-only (server-enforced).')

@section('actions')
<button class="btn primary" data-modal="usr">+ Add Account</button>
@endsection

@section('content')
@if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif

<div class="card">
    <div class="tbl-wrap">
        <table class="tbl" id="users-table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Organization</th><th>Role</th><th>Action</th></tr>
            </thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->organization ?? '—' }}</td>
                    <td><span class="badge {{ $u->isAdmin() ? 'warn' : 'ok' }}">{{ $roles[$u->role] ?? $u->role }}</span></td>
                    <td>
                        @if($u->is(auth()->user()))
                            <small class="muted">You (protected)</small>
                        @else
                            <form method="POST" action="{{ route('admin.users.role', $u) }}" style="display:inline-flex;gap:6px;align-items:center" data-once>
                                @csrf @method('PATCH')
                                <select name="role">
                                    @foreach($roles as $k => $label)
                                        <option value="{{ $k }}" @selected($u->role === $k)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="btn sm" data-confirm-title="Change this role?" data-confirm-label="Change role"
                                        data-confirm-details="{{ json_encode([['Account', $u->email], ['Current role', $roles[$u->role] ?? $u->role]], JSON_UNESCAPED_UNICODE) }}"
                                        data-confirm="The account's access changes immediately after you confirm.">Update</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline" data-once>
                                @csrf @method('DELETE')
                                <button class="btn sm danger" data-confirm-title="Delete this account?" data-confirm-label="Delete account"
                                        data-confirm-details="{{ json_encode([['Name', $u->name], ['Email', $u->email], ['Role', $roles[$u->role] ?? $u->role]], JSON_UNESCAPED_UNICODE) }}"
                                        data-confirm="This permanently removes the account and can't be undone.">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="usr">
    <div class="box">
        <h3>Add New Account</h3>

        <form class="form-grid" method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <label>Full Name<input name="name" value="{{ old('name') }}" required></label>
            <label>Official Email<input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>Organization<input name="organization" value="{{ old('organization') }}"></label>
            <label>Temporary Password<input type="password" name="password" placeholder="At least 8 characters" required></label>

            <label class="full">
                Role
                <select name="role" required>
                    @foreach($roles as $k => $label)
                        <option value="{{ $k }}" @selected(old('role') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <div class="full actions">
                <button class="btn primary">Create</button>
                <button type="button" class="btn" data-close>Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
