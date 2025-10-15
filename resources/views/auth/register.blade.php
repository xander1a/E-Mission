@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient text-gray-700 py-4" style="background: linear-gradient(135deg, #0d6efd 0%, #198754 100%);">
                    <div class="text-center">
                        <i class="fas fa-user-plus fa-2x mb-3"></i>
                        <h4 class="mb-0 fw-bold">Create New Mission Authorization Account</h4>
                       
                    </div>
                </div>
                
                <div class="card-body p-5">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.register') }}" class="needs-validation" novalidate>
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fas fa-user text-primary me-2"></i>Full Name
                            </label>
                            <input id="name" 
                                   type="text"
                                   class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autocomplete="name" 
                                   autofocus
                                   placeholder="Enter your full name">
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope text-primary me-2"></i>Email Address
                            </label>
                            <input id="email" 
                                   type="email"
                                   class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email"
                                   placeholder="Enter your email address">
                            @error('email')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Function/Role -->
                        <div class="mb-4">
                            <label for="function" class="form-label fw-semibold">
                                <i class="fas fa-briefcase text-primary me-2"></i>Function/Role
                            </label>
                            <select id="function" 
                                    name="function"
                                    class="form-select form-select-lg rounded-3 @error('function') is-invalid @enderror"
                                    required>
                                <option value="">Choose your role...</option>
                                <option value="Administrator" {{ old('function') == 'Administrator' ? 'selected' : '' }}>
                                    <i class="fas fa-cog"></i> Administrator
                                </option>
                                <option value="Destination" {{ old('function') == 'Destination' ? 'selected' : '' }}>
                                    <i class="fas fa-map-marker-alt"></i> Destination Manager
                                </option>
                                <option value="Teacher" {{ old('function') == 'Teacher' ? 'selected' : '' }}>
                                    <i class="fas fa-chalkboard-teacher"></i> Teacher
                                </option>

                                <option value="Daf" {{ old('function') == 'Daf' ? 'selected' : '' }}>
                                    <i class="fas fa-chalkboard-teacher"></i> Daf
                                </option>


                                  <option value="Copro" {{ old('function') == 'Copro' ? 'selected' : '' }}>
                                    <i class="fas fa-chalkboard-teacher"></i> Copro
                                </option>


                                  <option value="Supervisor" {{ old('function') == 'Supervisor' ? 'selected' : '' }}>
                                    <i class="fas fa-chalkboard-teacher"></i> Supervisor
                                </option>
                            </select>
                            @error('function')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-4">
                            <label for="phone" class="form-label fw-semibold">
                                <i class="fas fa-phone text-primary me-2"></i>Phone Number
                                <small class="text-muted">(Optional)</small>
                            </label>
                            <input id="phone" 
                                   type="tel"
                                   class="form-control form-control-lg rounded-3 @error('phone') is-invalid @enderror"
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="e.g., +250 123 456 789">
                            @error('phone')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-lock text-primary me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <input id="password" 
                                       type="password"
                                       class="form-control form-control-lg rounded-start-3 @error('password') is-invalid @enderror"
                                       name="password" 
                                       required 
                                       autocomplete="new-password" 
                                       placeholder="Create a strong password">
                                <button class="btn btn-outline-secondary rounded-end-3" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text">
                                <small><i class="fas fa-info-circle me-1"></i>Use at least 8 characters with a mix of letters, numbers, and symbols.</small>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">
                                <i class="fas fa-lock text-primary me-2"></i>Confirm Password
                            </label>
                            <div class="input-group">
                                <input id="password_confirmation" 
                                       type="password"
                                       class="form-control form-control-lg rounded-start-3"
                                       name="password_confirmation" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Confirm your password">
                                <button class="btn btn-outline-secondary rounded-end-3" type="button" id="togglePasswordConfirm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Supervisor Checkbox -->
                        <div class="mb-4">
                            <div class="form-check form-check-lg p-3 bg-light rounded-3">
                                <input class="form-check-input me-3" 
                                       type="checkbox"
                                       name="is_supervisor" 
                                       id="is_supervisor" 
                                       value="1"
                                       {{ old('is_supervisor') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_supervisor">
                                    <i class="fas fa-crown text-warning me-2"></i>I am a supervisor
                                    <br>
                                    <small class="text-muted">Check this if you have supervisory responsibilities</small>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2 mb-4">
                            <button type="submit"
                                    class="btn btn-lg rounded-3 fw-bold py-3 position-relative overflow-hidden"
                                    style="background: linear-gradient(135deg, #0d6efd 0%, #198754 100%); border: none; color: white;">
                                <span class="position-relative">
                                    <i class="fas fa-user-check me-2"></i>Create My Account
                                </span>
                            </button>
                        </div>

                        
                    </form>
                </div>
            </div>

            
        </div>
    </div>
</div>

<style>
    .card {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    
    .btn:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
    
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    
    .invalid-feedback {
        display: block;
    }
</style>

<script>
    // Password visibility toggle
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
    
    document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
        const passwordConfirm = document.getElementById('password_confirmation');
        const icon = this.querySelector('i');
        
        if (passwordConfirm.type === 'password') {
            passwordConfirm.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordConfirm.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
    
    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
    
    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strength = getPasswordStrength(password);
        // You can add password strength indicator here if needed
    });
    
    function getPasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        return score;
    }
</script>

@endsection