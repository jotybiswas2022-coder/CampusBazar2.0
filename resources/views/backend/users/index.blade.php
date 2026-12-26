@extends('backend.app')

@section('title', 'Users — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Users</h1>
            <p class="ad-sub">Give or remove admin access. Delete spam accounts.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <form method="GET" class="d-flex flex-wrap gap-2 mb-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email..." class="ad-input" style="max-width:300px;">
        <button type="submit" class="ad-btn ad-btn-primary">Search</button>
        <a href="{{ route('admin.users.index') }}" class="ad-btn">Clear</a>
    </form>

    <div class="ad-card">
        @if ($users->isEmpty())
            <div class="ad-empty"><i class="bi bi-people"></i> No users found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>User</th><th>Email</th><th>Role</th><th>Listings</th>
                            <th>Orders</th><th>Joined</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ad-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        {{ $user->name }}
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="ad-pill {{ $user->is_admin ? 'ad-pill-active' : '' }}">
                                        {{ $user->is_admin ? 'Admin' : 'Student' }}
                                    </span>
                                </td>
                                <td>{{ $user->products_count }}</td>
                                <td>{{ $user->orders_count }}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="ad-btn ad-btn-sm">
                                                {{ $user->is_admin ? 'Remove admin' : 'Make admin' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Delete this user and all their data?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $users->links() }}</div>
        @endif
    </div>

</div>
@endsection
