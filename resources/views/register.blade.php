<x-layout_form>
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                                @endforeach
                            </div>
                            @endif

                            <form class="user" method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Full Name" required autofocus>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <select class="form-control form-control-user @error('role') is-invalid @enderror" 
                                    id="role" name="role" required style="padding: 0.9rem 1 rem 1rem 1rem; height: 50px;">
                                        <option value="">Select Role</option>
                                        <option value="viewer" {{ old('role') == 'viewer' ? 'selected' : '' }}>Viewer</option>
                                        <option value="sales" {{ old('role') == 'sales' ? 'selected' : '' }}>Sales</option>
                                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    @error('role')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror" id="password" name="password" placeholder="Password" required>
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user" id="password_confirmation" name="password_confirmation" placeholder="Repeat Password" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Register Account
                                </button>
                            </form>

                            <hr>

                            <div class="text-center">
                                <a class="small" href="{{ route('login') }}">Already have an account? Login!</a>
                            </div>

                            <div class="text-center mt-3">
                                <a class="small" href="{{ url('/') }}">← Back to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-register-image {
            background: url("https://source.unsplash.com/featured/?office,team") center center;
            background-size: cover;
        }

        .form-control-user {
            border-radius: 10rem;
            padding: 0.75rem 1rem;
        }

        .btn-user {
            border-radius: 10rem;
            padding: 0.75rem 1rem;
        }

        /* Fix select display */
        select.form-control {
            appearance: auto !important;
            -webkit-appearance: menulist !important;
            -moz-appearance: menulist !important;
            background-image: none !important;
            padding-right: 0.75rem !important;
        }

        /* Remove any custom dropdown arrows that might be hiding text */
        select::-ms-expand {
            display: block !important;
        }

    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');

            // Force the browser to show the selected text
            if (roleSelect) {
                // Trigger a re-render
                setTimeout(() => {
                    roleSelect.style.display = 'none';
                    roleSelect.offsetHeight; // Force reflow
                    roleSelect.style.display = 'block';
                }, 100);

                // Log for debugging
                console.log('Selected value:', roleSelect.value);
                console.log('Selected text:', roleSelect.options[roleSelect.selectedIndex] ? .text);
            }
        });

    </script>
</x-layout_form>
