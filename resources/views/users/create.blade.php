@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-green-600 px-6 py-8">
            <div class="text-center text-white">
                <i class="fas fa-user-plus text-5xl mb-4"></i>
                {{-- <h4 class="text-2xl md:text-3xl font-bold">Create New Mission Authorization Account</h4> --}}
            </div>
        </div>
        
        <div class="p-6 md:p-10">
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-xl mr-3 mt-1"></i>
                        <div class="flex-1">
                            <strong class="font-bold">Please correct the following errors:</strong>
                            <ul class="mt-2 list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('user.register') }}">
                @csrf

                <!-- Full Name -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user text-blue-600 mr-2"></i>Full Name
                    </label>
                    <input id="name" 
                           type="text"
                           class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('name') border-red-500 @enderror"
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autocomplete="name" 
                           autofocus
                           placeholder="Enter your full name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-green-600 mr-2"></i>Email Address
                    </label>
                    <input id="email" 
                           type="email"
                           class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('email') border-red-500 @enderror"
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email"
                           placeholder="Enter your email address">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Function/Role -->
                <div class="mb-6">
                    <label for="function" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-briefcase text-purple-600 mr-2"></i>Function/Role
                    </label>
                    <select id="function" 
                            name="function"
                            class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('function') border-red-500 @enderror"
                            required>
                        <option value="">Choose your role...</option>
                        <option value="Administrator" {{ old('function') == 'Administrator' ? 'selected' : '' }}>👨‍💼 Administrator</option>
                        <option value="Destination" {{ old('function') == 'Destination' ? 'selected' : '' }}>📍 Destination Manager</option>
                        <option value="Teacher" {{ old('function') == 'Teacher' ? 'selected' : '' }}>👨‍🏫 Teacher</option>
                        <option value="Daf" {{ old('function') == 'Daf' ? 'selected' : '' }}>📊 Daf</option>
                        <option value="Coporo" {{ old('function') == 'Coporo' ? 'selected' : '' }}>👔 Coporo</option>
                        <option value="Supervisor" {{ old('function') == 'Supervisor' ? 'selected' : '' }}>🛡️ Supervisor</option>
                    </select>
                    @error('function')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-phone text-orange-600 mr-2"></i>Phone Number
                        <span class="text-gray-500 text-xs font-normal">(Optional)</span>
                    </label>
                    <input id="phone" 
                           type="tel"
                           class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('phone') border-red-500 @enderror"
                           name="phone" 
                           value="{{ old('phone') }}" 
                           placeholder="e.g., +250 123 456 789">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-red-600 mr-2"></i>Password
                    </label>
                    <div class="relative">
                        <input id="password" 
                               type="password"
                               class="w-full px-4 py-3 pr-12 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('password') border-red-500 @enderror"
                               name="password" 
                               required 
                               autocomplete="new-password" 
                               placeholder="Create a strong password">
                        <button type="button" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                                onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-times-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-600 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Use at least 8 characters with a mix of letters, numbers, and symbols.
                    </p>
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-red-600 mr-2"></i>Confirm Password
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" 
                               type="password"
                               class="w-full px-4 py-3 pr-12 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password"
                               placeholder="Confirm your password">
                        <button type="button" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                                onclick="togglePassword('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Supervisor Checkbox -->
                <div class="mb-8">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox"
                                   name="is_supervisor" 
                                   id="is_supervisor" 
                                   value="1"
                                   class="mt-1 h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                   {{ old('is_supervisor') ? 'checked' : '' }}>
                            <div class="ml-3">
                                <span class="font-semibold text-gray-900">I am a supervisor</span>
                                <p class="text-sm text-gray-600 mt-1">Check this if you have supervisory responsibilities</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mb-6">
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-green-600 text-white text-lg font-bold py-4 rounded-lg hover:from-blue-700 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-user-check mr-2"></i>Create My Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, button) {
        const field = document.getElementById(fieldId);
        const icon = button.querySelector('i');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection