@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h4 class="text-2xl font-bold text-white flex items-center">
                <i class="fas fa-id-card mr-3"></i>
                User Details
            </h4>
        </div>
        
        <div class="p-6 md:p-8">
            <!-- User Avatar Section -->
            <div class="flex items-center justify-center mb-8">
                <div class="h-24 w-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                    <span class="text-white text-4xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                </div>
            </div>

            <!-- User Information -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-user text-blue-600 mr-3 w-5"></i>
                        Name:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900 font-medium">{{ $user->name }}</div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-envelope text-green-600 mr-3 w-5"></i>
                        Email:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900">{{ $user->email }}</div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-briefcase text-purple-600 mr-3 w-5"></i>
                        Function:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900">{{ $user->function ?? 'N/A' }}</div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-phone text-orange-600 mr-3 w-5"></i>
                        Phone:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900">{{ $user->phone ?? 'N/A' }}</div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-user-tag text-indigo-600 mr-3 w-5"></i>
                        Role:
                    </div>
                    <div class="w-full sm:w-3/5">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-user-shield text-red-600 mr-3 w-5"></i>
                        Supervisor:
                    </div>
                    <div class="w-full sm:w-3/5">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $user->is_supervisor ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            <i class="fas {{ $user->is_supervisor ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ $user->is_supervisor ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-envelope-circle-check text-teal-600 mr-3 w-5"></i>
                        Email Verified:
                    </div>
                    <div class="w-full sm:w-3/5">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            <i class="fas {{ $user->email_verified_at ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ $user->email_verified_at ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-calendar-plus text-blue-600 mr-3 w-5"></i>
                        Created At:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>

                <div class="flex flex-col sm:flex-row border-b border-gray-200 pb-4">
                    <div class="w-full sm:w-2/5 font-semibold text-gray-700 flex items-center mb-2 sm:mb-0">
                        <i class="fas fa-calendar-check text-green-600 mr-3 w-5"></i>
                        Updated At:
                    </div>
                    <div class="w-full sm:w-3/5 text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-end pt-8 border-t border-gray-200 mt-8">
                <a href="{{ route('users.index') }}" 
                    class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back
                </a>
                <a href="{{ route('users.edit', $user) }}" 
                    class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium shadow-md hover:shadow-lg">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection