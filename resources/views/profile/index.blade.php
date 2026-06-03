@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')

<div class="row g-4">

    <!-- Profile Info Card -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-4">
                <img src="{{ asset('uploads/profiles/' . $user->profile_picture) }}"
                     alt="Profile Picture"
                     id="profilePreview"
                     style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:3px solid #198754;">
                <h5 class="mt-3 mb-0 fw-bold">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                <span class="badge bg-success">Active User</span>

                <hr>

                <!-- Upload Profile Picture -->
                <form method="POST" action="{{ route('profile.picture') }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label fw-semibold small">Profile Picture</label>
                    <input type="file" name="profile_picture" id="pictureInput"
                           class="form-control form-control-sm @error('profile_picture') is-invalid @enderror"
                           accept="image/*"
                           onchange="previewImage(this)">
                    @error('profile_picture')
                        <div class="invalid-feedback text-start">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-sm btn-success mt-2 w-100">
                        <i class="bi bi-upload me-1"></i> Upload Photo
                    </button>
                </form>

                <div class="mt-3 text-start">
                    <small class="text-muted d-block"><i class="bi bi-calendar me-1"></i> Joined: {{ $user->created_at->format('M d, Y') }}</small>
                    @if($user->gender)
                    <small class="text-muted d-block"><i class="bi bi-person me-1"></i> {{ $user->gender }}</small>
                    @endif
                    @if($user->phone)
                    <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i> {{ $user->phone }}</small>
                    @endif
                    @if($user->address)
                    <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i> {{ $user->address }}</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Form -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Edit Profile Information</h6>
                <small class="text-muted">Update your personal details</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $user->phone) }}" placeholder="e.g. 09XXXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select gender</option>
                                @foreach(['Male','Female','Prefer not to say'] as $g)
                                    <option value="{{ $g }}" {{ old('gender', $user->gender) == $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address', $user->address) }}"
                                   placeholder="Your address">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-1"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Change Password</h6>
                <small class="text-muted">Update your account password</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   placeholder="Enter current password" required>
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter new password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" placeholder="Repeat new password" required>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning px-4">
                                <i class="bi bi-lock me-1"></i> Change Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
