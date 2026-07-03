@extends("master")
@section("admin")

<div class="page-content">
    <div class="container-fluid">
        
        <div class="row">

    <!-- Profile Information -->
    <div class="col-lg-6">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">Profile Information</h4>

                @if(session('profile_success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('profile_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form
                    id="profileForm"
                    action="{{ route('profile.update-information') }}"
                    method="POST"
                >
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            class="form-control"
                            value="{{ auth()->user()->email }}"
                            disabled
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Name</label>

                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            placeholder="Enter your name"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary position-relative"
                        id="profileButton"
                    >
                        <span id="profileButtonText">Save Changes</span>

                        <span
                            id="profileButtonSpinner"
                            class="spinner-border spinner-border-sm text-white position-absolute top-50 start-50 translate-middle d-none"
                            role="status"
                            aria-hidden="true"
                        ></span>
                    </button>

                </form>

            </div>
        </div>

    </div>

    <!-- Change Password -->
    <div class="col-lg-6">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">Change Password</h4>

                @if(session('password_success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('password_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('password_error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('password_error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form
                    id="passwordForm"
                    action="{{ route('profile.update-password') }}"
                    method="POST"
                >
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>

                        <input
                            type="password"
                            required
                            class="form-control"
                            name="current_password"
                            placeholder="Current Password"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>

                        <input
                            type="password"
                            required
                            class="form-control"
                            name="new_password"
                            placeholder="New Password"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm Password</label>

                        <input
                            type="password"
                            required
                            class="form-control"
                            name="new_password_confirmation"
                            placeholder="Confirm Password"
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary position-relative"
                        id="passwordButton"
                    >
                        <span id="passwordButtonText">Update Password</span>

                        <span
                            id="passwordButtonSpinner"
                            class="spinner-border spinner-border-sm text-white position-absolute top-50 start-50 translate-middle d-none"
                            role="status"
                            aria-hidden="true"
                        ></span>
                    </button>

                </form>

            </div>
        </div>

    </div>

</div>

    </div>
</div>

<script>

    document.getElementById('profileForm').addEventListener('submit', function () {

        document.getElementById('profileButton').disabled = true;

        document.getElementById('profileButtonText').classList.add('invisible');

        document.getElementById('profileButtonSpinner').classList.remove('d-none');

    });

    document.getElementById('passwordForm').addEventListener('submit', function () {

        document.getElementById('passwordButton').disabled = true;

        document.getElementById('passwordButtonText').classList.add('invisible');

        document.getElementById('passwordButtonSpinner').classList.remove('d-none');

    });

</script>


@endsection