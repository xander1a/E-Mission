@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <h4 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-file-alt mr-3"></i>
                    Mission Authorization For {{ $user->name }}
                </h4>
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    @if($mission->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($mission->status == 'approved') bg-blue-100 text-blue-800
                    @elseif($mission->status == 'completed') bg-green-100 text-green-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst($mission->status) }}
                </span>
            </div>
        </div>
        
        <div class="p-6 md:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Mission Details -->
                <div>
                    <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Mission Details
                    </h5>
                    <div class="space-y-3">
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-user text-blue-500 mr-2 w-4"></i>
                                Issued to:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->user->name }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-briefcase text-purple-500 mr-2 w-4"></i>
                                Function:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->user->function }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-bullseye text-green-500 mr-2 w-4"></i>
                                Purpose:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->purpose }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-map-marker-alt text-red-500 mr-2 w-4"></i>
                                Destination:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->destination }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-car text-orange-500 mr-2 w-4"></i>
                                Transport:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->means_of_transport }}</div>
                        </div>
                    </div>
                </div>

                <!-- Dates & Logistics -->
                <div>
                    <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
                        Dates & Logistics
                    </h5>
                    <div class="space-y-3">
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-plane-departure text-blue-500 mr-2 w-4"></i>
                                Departure Date:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->departure_date->format('d/m/Y') }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-plane-arrival text-green-500 mr-2 w-4"></i>
                                Returning Date:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->returning_date->format('d/m/Y') }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-clock text-purple-500 mr-2 w-4"></i>
                                Duration:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->duration }} days</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-credit-card text-indigo-500 mr-2 w-4"></i>
                                Account Number:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->account_number ?? 'N/A' }}</div>
                        </div>
                        <div class="flex">
                            <div class="w-2/5 font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-money-bill-wave text-green-500 mr-2 w-4"></i>
                                Allowances:
                            </div>
                            <div class="w-3/5 text-gray-600">{{ $mission->mission_allowances }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approval Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Supervisor Approval -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-50 to-blue-50 px-4 py-3 flex justify-between items-center border-b">
                        <h5 class="font-bold text-gray-800 flex items-center">
                            <i class="fas fa-user-shield text-purple-600 mr-2"></i>
                            Supervisor Approval
                        </h5>
                        @if($mission->supervisorConfirmation)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Approved
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </span>
                        @endif
                    </div>
                    <div class="p-4">
                        @if($mission->supervisorConfirmation)
                            <div class="space-y-2">
                                <p class="text-sm">
                                    <span class="font-semibold text-gray-700">Approved by:</span>
                                    <span class="text-gray-600">{{ $mission->supervisor->name }}</span>
                                </p>
                                <p class="text-sm">
                                    <span class="font-semibold text-gray-700">Date:</span>
                                    <span class="text-gray-600">{{ $mission->supervisorConfirmation->confirmed_at->format('d/m/Y H:i') }}</span>
                                </p>
                                @if($mission->supervisorConfirmation->comments)
                                    <p class="text-sm">
                                        <span class="font-semibold text-gray-700">Comments:</span>
                                        <span class="text-gray-600">{{ $mission->supervisorConfirmation->comments }}</span>
                                    </p>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-hourglass-half mr-2"></i>
                                Waiting for supervisor approval
                            </p>
                            @can('supervisorConfirm', $mission)
                                <a href="{{ route('confirmations.supervisor', $mission) }}" 
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                    <i class="fas fa-check-circle mr-2"></i> Approve Mission
                                </a>
                            @else
                                <p class="text-gray-400 text-sm">Only {{ $mission->supervisor->name }} can approve this mission</p>
                            @endcan
                        @endif
                    </div>
                </div>

                <!-- Destination Confirmation -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-green-50 to-blue-50 px-4 py-3 flex justify-between items-center border-b">
                        <h5 class="font-bold text-gray-800 flex items-center">
                            <i class="fas fa-map-marked-alt text-green-600 mr-2"></i>
                            Destination Confirmation
                        </h5>
                        @if($mission->destinationConfirmation && $mission->destinationConfirmation->departure_time)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Completed
                            </span>
                        @elseif($mission->destinationConfirmation)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                <i class="fas fa-spinner mr-1"></i>In Progress
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </span>
                        @endif
                    </div>
                    <div class="p-4">
                        @if($mission->destinationConfirmation)
                            <div class="space-y-2">
                                <p class="text-sm">
                                    <span class="font-semibold text-gray-700">Confirmed by:</span>
                                    <span class="text-gray-600">{{ $mission->destinationConfirmation->user->name }}</span>
                                </p>
                                <p class="text-sm">
                                    <span class="font-semibold text-gray-700">Arrival:</span>
                                    <span class="text-gray-600">{{ $mission->destinationConfirmation->arrival_time->format('d/m/Y H:i') }}</span>
                                </p>
                                @if($mission->destinationConfirmation->departure_time)
                                    <p class="text-sm">
                                        <span class="font-semibold text-gray-700">Departure:</span>
                                        <span class="text-gray-600">{{ $mission->destinationConfirmation->departure_time->format('d/m/Y H:i') }}</span>
                                    </p>
                                @else
                                    <p class="text-sm">
                                        <span class="font-semibold text-gray-700">Departure:</span>
                                        <span class="text-yellow-600">Not yet confirmed</span>
                                    </p>
                                @endif
                                @if($mission->destinationConfirmation->comments)
                                    <p class="text-sm">
                                        <span class="font-semibold text-gray-700">Comments:</span>
                                        <span class="text-gray-600">{{ $mission->destinationConfirmation->comments }}</span>
                                    </p>
                                @endif
                                
                                @can('destinationConfirm', $mission)
                                    @if(!$mission->destinationConfirmation->departure_time)
                                        <div class="pt-3 border-t mt-3">
                                            <a href="{{ route('confirmations.destination', $mission) }}" 
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                                <i class="fas fa-sign-out-alt mr-2"></i> Confirm Departure
                                            </a>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        @else
                            <p class="text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-hourglass-half mr-2"></i>
                                Waiting for destination confirmation
                            </p>
                            @can('destinationConfirm', $mission)
                                <a href="{{ route('confirmations.destination', $mission) }}" 
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                    <i class="fas fa-sign-in-alt mr-2"></i> Confirm Arrival
                                </a>
                            @else
                                <p class="text-gray-400 text-sm">Only destination institution staff can confirm</p>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('missions.index') }}" 
                    class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to List
                </a>
                @if(Auth::user()->function == 'Administrator')
                    @if($mission->user_id == Auth::id() && $mission->status == 'pending')
                        <button class="inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-red-500 text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200 font-medium">
                            <i class="fas fa-times-circle mr-2"></i>
                            Cancel Mission
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection