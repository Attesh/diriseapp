@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <h5 class="mb-0 h6">{{translate('Add New Driver')}}</h5>
</div>

<div class="col-lg-6 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{translate('Driver Information')}}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('drivers.store') }}" method="POST">

                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="fs-12 fw-700 text-soft-dark">Your name</label>
                    <input type="text" class="form-control rounded-0" value="" placeholder="Full Name" name="name"
                        required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Your Email</label>
                    <input type="email" class="form-control rounded-0" value="" placeholder="Email" name="email"
                        required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Your Phone</label>
                    <input type="tel" class="form-control rounded-0" value="" placeholder="Phone" name="phone" required>
                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- password -->
                <div class="form-group mb-0">
                    <label for="password" class="fs-12 fw-700 text-soft-dark">Password</label>
                    <div class="position-relative">
                        <input type="password" class="form-control rounded-0" placeholder="Password" name="password"
                            required min="8">
                        <i class="password-toggle las la-2x la-eye"></i>
                    </div>
                    <div class="text-right mt-1">
                        <span class="fs-12 fw-400 text-gray-dark">Password must contain at least 8 digits</span>
                    </div>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- password Confirm -->
                <div class="form-group">
                    <label for="password_confirmation" class="fs-12 fw-700 text-soft-dark">Confirm Password</label>
                    <div class="position-relative">
                        <input type="password" class="form-control rounded-0" placeholder="Confirm Password"
                            name="password_confirmation" required min="8">
                        <i class="password-toggle las la-2x la-eye"></i>
                    </div>
                    @error('password_confirmation')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-0 text-right">
                    <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section("script")
<script>
    $('.password-toggle').click(function(){
        var $this = $(this);
        if ($this.siblings('input').attr('type') == 'password') {
            $this.siblings('input').attr('type', 'text');
            $this.removeClass('la-eye').addClass('la-eye-slash');
        } else {
            $this.siblings('input').attr('type', 'password');
            $this.removeClass('la-eye-slash').addClass('la-eye');
        }
    });
</script>
@endsection
