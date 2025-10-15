@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-center">
        <div class="w-full">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold">My Mission Authorizations</h2>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                        <span class="text-2xl">&times;</span>
                    </button>
                </div>
            @endif

            @if($missions->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($missions as $mission)
                        <div class="flex flex-col">
                            <div class="bg-white rounded-lg shadow h-full flex flex-col">
                                <div class="p-6 flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <h5 class="text-xl font-medium">{{ Str::limit($mission->purpose, 40) }}</h5>
                                        <span class="px-2 py-1 text-xs font-semibold rounded
                                            @if($mission->status == 'pending') bg-yellow-500 text-white
                                            @elseif($mission->status == 'approved') bg-blue-400 text-white
                                            @elseif($mission->status == 'completed') bg-green-500 text-white
                                            @else bg-gray-500 text-white @endif">
                                            {{ ucfirst($mission->status) }}
                                        </span>
                                    </div>
                                    <h6 class="text-base mb-2 text-gray-600">To: {{ $mission->destination }}</h6>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-calendar-alt mr-1"></i> 
                                        {{ $mission->departure_date->format('M d, Y') }} - {{ $mission->returning_date->format('M d, Y') }}
                                        ({{ $mission->duration }} days)
                                    </p>
                                    <div class="flex justify-between items-center mt-3 gap-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('missions.show', $mission) }}" class="px-3 py-1.5 text-sm border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition">
                                                View Details
                                            </a>
                                            @if($mission->status == 'approved' || $mission->status == 'completed')
                                                <a href="{{ route('reports.create', $mission) }}" class="px-3 py-1.5 text-sm bg-green-600 text-white rounded hover:bg-green-700 transition">
                                                    <i class="fas fa-file-alt mr-1"></i> Make Report
                                                </a>
                                            @endif
                                        </div>
                                        <div class="flex gap-1">
                                            @if($mission->supervisorConfirmation)
                                                <span class="px-2 py-1 text-xs bg-green-500 text-white rounded" title="Supervisor Approved">
                                                    <i class="fas fa-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs bg-gray-500 text-white rounded" title="Pending Supervisor Approval">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            @endif
                                            
                                            @if($mission->destinationConfirmation)
                                                <span class="px-2 py-1 text-xs bg-green-500 text-white rounded" title="Destination Confirmed">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs bg-gray-500 text-white rounded" title="Pending Destination Confirmation">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="px-6 py-3 bg-transparent border-t border-gray-200">
                                    <small class="text-sm text-gray-600">Created: {{ $mission->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-6xl text-gray-400 mb-3"></i>
                    <h4 class="text-xl font-medium mb-2">No missions found</h4>
                    <p class="text-gray-600">You haven't created any mission authorizations yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection