<table class="table table-hover text-nowrap">
    <thead>
        <tr>
            <th width="60">ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th width="100">Status</th>
            <th width="100">Actions</th>
        </tr>
    </thead>
    <tbody>
        @if($users->isNotEmpty())
            @foreach ($users as $user)
            <tr>
                <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                    class="user-row" style="cursor:pointer;"                    
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-user-email="{{ $user->email }}"
                    data-user-phone="{{ $user->phone }}"
                    data-user-status="{{ $user->status }}"
                    data-user-created_at="{{ $user->created_at->format('d M Y') }}"
                    data-user-orders="{{ $user->orders->count() }}">

                    {{ $loop->iteration }}</td>
                
                <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" 
                    data-user-id="{{ $user->id }}"
                    class="user-row" style="cursor:pointer;"
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-user-email="{{ $user->email }}"
                    data-user-phone="{{ $user->phone }}"
                    data-user-status="{{ $user->status }}"
                    data-user-created_at="{{ $user->created_at->format('d M Y') }}"
                    data-user-orders="{{ $user->orders->count() }}">
                    {{ $user->name }}</td>
                
                <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" 
                    data-user-id="{{ $user->id }}"
                    class="user-row" style="cursor:pointer;"
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-user-email="{{ $user->email }}"
                    data-user-phone="{{ $user->phone }}"
                    data-user-status="{{ $user->status }}"
                    data-user-created_at="{{ $user->created_at->format('d M Y') }}"
                    data-user-orders="{{ $user->orders->count() }}">
                    {{ $user->email }}</td>
                
                <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" 
                    data-user-id="{{ $user->id }}"
                    class="user-row" style="cursor:pointer;"
                    data-user-id="{{ $user->id }}"
                    data-user-name="{{ $user->name }}"
                    data-user-email="{{ $user->email }}"
                    data-user-phone="{{ $user->phone }}"
                    data-user-status="{{ $user->status }}"
                    data-user-created_at="{{ $user->created_at->format('d M Y') }}"
                    data-user-orders="{{ $user->orders->count() }}">
                    {{ $user->phone }}</td>
                
                <td>
                    <label class="toggle-switch">
                        <input type="checkbox"
                            {{ $user->status === 'active' ? 'checked' : '' }}
                            onchange="toggleStatus({{ $user->id }}, this)">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td class="align-middle text-center">
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-outline-primary mr-1">
                        <i class="fas fa-edit"></i>
                    </a>

                    <button type="button" class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal" 
                            data-bs-target="#staticBackdrop"
                            data-user-id="{{ $user->id }}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" class="text-center">No users found</td>
            </tr>
        @endif
    </tbody>
</table>


{{-- Pagination --}} 
<div class="px-3 py-2 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        Showing {{ $users->firstItem() }} - {{ $users->lastItem() }} 
        of {{ $users->total() }} users
        @if(request('keyword'))
            for <strong>"{{ request('keyword') }}"</strong>
        @endif
        @if(request('status') && request('status') != 'all')
            — Status: <strong>{{ request('status') }}</strong>
        @endif
    </div>
    {{ $users->links() }}  {{-- For fix pagination we add Paginator class in AppServiceProvider--}}
</div>