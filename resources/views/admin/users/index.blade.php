@extends('admin.layouts.app')
@section('title', 'Users')

@section('content')

@include('admin.users.partials.titleStats')

<section class="content">
    <div class="container-fluid">

        @include('admin.message')

        @include('admin.users.partials.usersidebar') {{-- user-sidebar --}} 

        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Delete User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this user?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <form action="" method="get" id="filterForm">
                <div class="card-header d-flex align-items-center flex-wrap" style="gap: 10px;">

                {{-- Status Filter --}}
                <select name="status" class="form-control" style="width: 130px; appearance: auto; -webkit-appearance: auto;">
                    <option class="bg-secondary" value="all"      {{ request('status') == 'all'      ? 'selected' : '' }}>All Status</option>
                    <option class="bg-secondary" value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                    <option class="bg-secondary" value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>

                {{-- Sort By --}}
                <select name="sortBy" class="form-control" style="width: 130px; appearance: auto; -webkit-appearance: auto;">
                    <option class="bg-secondary" value="created_at" {{ request('sortBy') == 'created_at' ? 'selected' : '' }}>Sort By Date</option>
                    <option class="bg-secondary" value="name"       {{ request('sortBy') == 'name'       ? 'selected' : '' }}>Sort By Name</option>
                    <option class="bg-secondary" value="email"      {{ request('sortBy') == 'email'      ? 'selected' : '' }}>Sort By Email</option>
                </select>

                {{-- Sort Order --}}
                <select name="order" class="form-control" style="width: 130px; appearance: auto; -webkit-appearance: auto;">
                    <option class="bg-secondary" value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Newest First</option>
                    <option class="bg-secondary" value="asc"  {{ request('order') == 'asc'  ? 'selected' : '' }}>Oldest First</option>
                </select>

                {{-- Reset --}}
                <a href="" id="resetBtn" class="btn reset-btn">
                    <i class="fas fa-redo mr-1"></i> Reset
                </a>

                {{-- search  --}}
                <div class="ml-auto">
                    <div class="input-group" style="width: 250px;">
                        <input value="{{ Request::get('keyword') }}" type="text" name="keyword"
                            class="form-control" autocomplete="off" placeholder="Search name or email...">
                    </div>
                </div>

            </div>
            </form>

            {{-- Table --}}
            <div class="card-body table-responsive p-0" id="usersTableContainer">                                
                @include('admin.users.partials.table', compact('users'))
            </div>
    </div>
</section>

@endsection

@section('customJs')
<script>

    // Update Status
    function toggleStatus(userId, checkbox) {
        const newStatus = checkbox.checked ? 'active' : 'inactive';

        $.ajax({
            url: `/admin/users/${userId}/status`,
            method: 'PATCH',
            data: { status: newStatus },
            success: function(data) {
                if (data.success) {
                    toastSuccess(`User ${newStatus === 'active' ? 'activated' : 'deactivated'} successfully`);
                } else {
                    // ❌ Revert toggle if failed
                    checkbox.checked = !checkbox.checked;
                }
            },
            error: function() {
                // ❌ Revert toggle on error
                checkbox.checked = !checkbox.checked;
                toastError('Something went wrong. Please try again.');
            }
        });
    }

    function toastSuccess(message) {
        $(document).Toasts('create', {
            title: 'Success',
            body: message,
            autohide: true,
            delay: 2000,
            class: 'bg-success'
        });
    }
    function toastError(message) {
        $(document).Toasts('create', {
            title: 'Error',
            body: message,
            autohide: true,
            delay: 2000,
            class: 'bg-danger'
        });
    }

    // AJAX filter function

    function loadUsers() {        
        const keyword = $('input[name="keyword"]').val();
        const status  = $('select[name="status"]').val();
        const sortBy  = $('select[name="sortBy"]').val();
        const order   = $('select[name="order"]').val();

        $.ajax({
            url: '{{ route("user.index") }}',
            method: 'GET',
            data: {
                keyword: keyword,
                status: status,
                sortBy: sortBy,
                order: order,
            },
            success: function(response) {
                if (response.success) {
                    $('#usersTableContainer').html(response.html);
                }
            },
            error: function() {
                toastError('Failed to load users.');
            }
        });
    }

    // Trigger on filter change
    $('select[name="status"]').on('change', loadUsers);
    $('select[name="sortBy"]').on('change', loadUsers);
    $('select[name="order"]').on('change',  loadUsers);

    // Trigger on search input (live search)

    $('input[name="keyword"]').on('input', function() {
        clearTimeout(window.searchTimer);
        window.searchTimer = setTimeout(loadUsers, 200);
    });

    // Prevent form from submitting normally
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        loadUsers();
    });

    // Reset button
    $('#resetBtn').on('click', function() {
        $('input[name="keyword"]').val('');
        $('select[name="status"]').val('all');
        $('select[name="sortBy"]').val('created_at');
        $('select[name="order"]').val('desc');
        loadUsers();
    });


    // ✅ Use event delegation so it works after AJAX reload too
    $(document).on('click', '.user-row', function () {
        const row = $(this);
        $('#canvas-id').text(row.data('user-id'));
        $('#canvas-name').text(row.data('user-name'));
        $('#canvas-email').text(row.data('user-email'));
        $('#canvas-phone').text(row.data('user-phone'));
        $('#canvas-status').text(row.data('user-status'));
        $('#canvas-created_at').text(row.data('user-created_at'));
        $('#canvas-orders').text(row.data('user-orders'));
    });

    // Delete modal
    $(document).on('click', '[data-bs-target="#staticBackdrop"]', function () {
        const userId = $(this).data('user-id');
        $('#deleteForm').attr('action', `/admin/users/${userId}/delete`);
    });

</script>
@endsection
