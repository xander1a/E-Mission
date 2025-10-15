@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h4 class="text-2xl font-bold text-white flex items-center">
                <i class="fas fa-plus-circle mr-3"></i>
                Create New Mission Authorization
            </h4>
        </div>
        
        <div class="p-6 md:p-8">
            <form method="POST" action="{{ route('missions.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="purpose" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-bullseye text-blue-600 mr-2"></i>
                            Purpose of Mission <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('purpose') border-red-500 @enderror" 
                            id="purpose" 
                            name="purpose" 
                            value="{{ old('purpose') }}" 
                            placeholder="Enter mission purpose"
                            required>
                        @error('purpose')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="destination" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                            Destination <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('destination') border-red-500 @enderror" 
                            id="destination" 
                            name="destination" 
                            value="{{ old('destination') }}" 
                            placeholder="Enter destination"
                            required>
                        @error('destination')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="means_of_transport" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-car text-green-600 mr-2"></i>
                            Means of Transport <span class="text-red-500">*</span>
                        </label>
                        <select 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('means_of_transport') border-red-500 @enderror" 
                            id="means_of_transport" 
                            name="means_of_transport" 
                            required>
                            <option value="">Select Transport</option>
                            <option value="Private Vehicle" {{ old('means_of_transport') == 'Private Vehicle' ? 'selected' : '' }}>🚗 Private Vehicle</option>
                            <option value="Public Transport" {{ old('means_of_transport') == 'Public Transport' ? 'selected' : '' }}>🚌 Public Transport</option>
                            <option value="Institutional Vehicle" {{ old('means_of_transport') == 'Institutional Vehicle' ? 'selected' : '' }}>🚙 Institutional Vehicle</option>
                            <option value="Air Travel" {{ old('means_of_transport') == 'Air Travel' ? 'selected' : '' }}>✈️ Air Travel</option>
                        </select>
                        @error('means_of_transport')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="supervisor_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user-shield text-purple-600 mr-2"></i>
                            Supervisor <span class="text-red-500">*</span>
                        </label>
                        <select 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('supervisor_id') border-red-500 @enderror" 
                            id="supervisor_id" 
                            name="supervisor_id" 
                            required>
                            <option value="">Select Supervisor</option>
                            @foreach($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}" {{ old('supervisor_id') == $supervisor->id ? 'selected' : '' }}>
                                    {{ $supervisor->name }} ({{ $supervisor->function }})
                                </option>
                            @endforeach
                        </select>
                        @error('supervisor_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="departure_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar-day text-blue-600 mr-2"></i>
                            Departure Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('departure_date') border-red-500 @enderror" 
                            id="departure_date" 
                            name="departure_date" 
                            value="{{ old('departure_date') }}" 
                            required>
                        @error('departure_date')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="returning_date" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar-check text-green-600 mr-2"></i>
                            Returning Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('returning_date') border-red-500 @enderror" 
                            id="returning_date" 
                            name="returning_date" 
                            value="{{ old('returning_date') }}" 
                            required>
                        @error('returning_date')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="account_number" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-credit-card text-indigo-600 mr-2"></i>
                            Account Number
                        </label>
                        <input type="text" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('account_number') border-red-500 @enderror" 
                            id="account_number" 
                            name="account_number" 
                            value="{{ old('account_number') }}"
                            placeholder="Enter account number">
                        @error('account_number')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="mission_allowances" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                            Mission Allowances <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('mission_allowances') border-red-500 @enderror" 
                            id="mission_allowances" 
                            name="mission_allowances" 
                            value="{{ old('mission_allowances', 'To be covered by RP Karongi College') }}" 
                            required>
                        @error('mission_allowances')
                            <p class="mt-1 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="teacher_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-chalkboard-teacher text-orange-600 mr-2"></i>
                        Field Agent <span class="text-red-500">*</span>
                    </label>
                    <select 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('teacher_id') border-red-500 @enderror" 
                        id="teacher_id" 
                        name="teacher_id" 
                        required>
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }} ({{ $teacher->function }})
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <p class="mt-1 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-end pt-6 border-t border-gray-200">
                    <a href="{{ route('missions.index') }}" 
                        class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-medium">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" 
                        class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium shadow-md hover:shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Mission Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Calculate duration automatically when dates change
    document.getElementById('departure_date').addEventListener('change', calculateDuration);
    document.getElementById('returning_date').addEventListener('change', calculateDuration);
    
    function calculateDuration() {
        const departure = new Date(document.getElementById('departure_date').value);
        const returning = new Date(document.getElementById('returning_date').value);
        
        if (departure && returning && returning > departure) {
            const diffTime = Math.abs(returning - departure);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            // You can display this somewhere if needed
            console.log('Duration:', diffDays, 'days');
        }
    }
</script>
@endsection