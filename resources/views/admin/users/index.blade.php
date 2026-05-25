@extends('layouts.admin')

@section('title', 'Manage Users')
@section('page_title', 'User Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <!-- Filters Bar -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">All Roles</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search', 'role']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Users Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Registered Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" alt="Avatar">
                                @else
                                    <i class="fa-solid fa-circle-user fs-2 text-secondary"></i>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill">Admin</span>
                                @else
                                    <span class="badge bg-secondary text-white px-3 py-2 rounded-pill">User</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <form action="{{ route('admin.users.toggle-role', $user->id) }}" method="POST" onsubmit="return confirm('Toggle role for this user?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm py-2 px-3" style="border-radius: 8px;">Toggle Role</button>
                                    </form>
                                    
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user account permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3" style="border-radius: 8px;" {{ $user->id === auth()->id() ? 'disabled' : '' }}><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
    </div>

@endsection
