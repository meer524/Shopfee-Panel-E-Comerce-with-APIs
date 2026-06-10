@extends('admin.layouts.app')
@section('title', 'Setting')

@section('content')

<section class="content-header">                    
    <div class="container-fluid" >
        <div class="page-header-card">
            <div>
                <h4><i class="fas fa-user-cog mr-2"></i>Setting</h4>
                <p>Track, Manage and update your account details and security passwords.</p>
            </div>
        </div>
    </div>
</section>


<section class="content">
    <div class="container-fluid">
        <div class="row">

            {{-- ✅ Left — Profile Info --}}
            <div class="col-md-6">
                <div class="card ">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user mr-2"></i>Profile Information</h3>
                    </div>
                    <div class="card-body">

                        @if(session('profileSuccess'))
                            <div class="alert alert-success">{{ session('profileSuccess') }}</div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label style="font-size: 1rem;">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Full Name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label style="font-size: 1rem;">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label style="font-size: 1rem;">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                    class="form-control @error('phone') is-invalid @enderror" placeholder="Phone">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn  btn-primary">
                                <i class="fas fa-save mr-1"></i> Update 
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            {{-- ✅ Right — Change Password --}}
            <div class="col-md-6">
                <div class="card ">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Change Password</h3>
                    </div>
                    <div class="card-body">

                        @if(session('passwordSuccess'))
                            <div class="alert alert-success">{{ session('passwordSuccess') }}</div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <input type="password" name="current_password"
                                    class="form-control mt-4 @error('current_password') is-invalid @enderror"
                                    placeholder="Current Password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="new_password"
                                    class="form-control mt-4 @error('new_password') is-invalid @enderror"
                                    placeholder="New Password">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="new_password_confirmation"
                                    class="form-control mt-4 mb-4"
                                    placeholder="Confirm New Password">
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key mr-1"></i> Update
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@section('customJs')

@endsection