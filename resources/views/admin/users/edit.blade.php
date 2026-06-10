
@extends('admin.layouts.app')

@section('content')

<section class="content-header">                    
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Update User</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('user.index') }}" class="btn reset-btn">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <form action="{{ route('user.update', $user->id) }}" method="post">
            @csrf
           @method('PUT')
            <div class="card-body">                             
                <div class="row">
                    <div class="col-md-6">
    <div class="mb-3">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" autocomplete="off" value="{{ old('name', $user->name) }}"
            class="form-control @error('name') is-invalid @enderror" placeholder="Name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="email">Email</label>
        <input type="text" name="email" id="email" autocomplete="off" value="{{ old('email', $user->email) }}"
            class="form-control @error('email') is-invalid @enderror" placeholder="Email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" autocomplete="off" value="{{ old('phone', $user->phone) }}"
            class="form-control @error('phone') is-invalid @enderror" placeholder="Phone">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="status">Status</label>
        <select name="status" id="status"
            class="form-control @error('status') is-invalid @enderror">
            <option {{ $user->status == 'active' ? 'selected' : '' }} value="active">Active</option>
            <option {{ $user->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>                          
                </div>
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('user.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>

@endsection

@section('customJs')
<script>

</script>
@endsection
