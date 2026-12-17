@extends('admin.panel')

@section('title', 'Admin users')

@section('content')
    <header class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Admin users</h1>
            <p class="text-secondary mb-0">People who can sign in to this admin panel.</p>
        </div>
        <a class="btn btn-admin" href="{{ route('admin.users.create') }}">Add admin</a>
    </header>

    <div class="admin-card p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-4">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col" class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                        <tr>
                            <td class="ps-4">{{ $admin->name }}</td>
                            <td>
                                {{ $admin->email }}
                                @if ($admin->is(auth()->user()))
                                    <span class="badge text-bg-secondary ms-1">You</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                @if ($admin->is(auth()->user()))
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.settings.edit') }}">Settings</a>
                                @else
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.edit', $admin) }}">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
