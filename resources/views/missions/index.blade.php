@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-paper-plane text-blue-600 mr-2"></i>
                My Mission Authorizations
            </h2>
        </div>

        {{-- ✅ Flash message --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-md alert"
                role="alert">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="text-green-700 hover:text-green-900"
                        onclick="this.parentElement.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-md alert"
                role="alert">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="text-red-700 hover:text-red-900"
                        onclick="this.parentElement.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @if ($missions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($missions as $mission)
                    <div
                        class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 border-l-4 border-blue-500">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h5 class="text-xl font-semibold text-gray-800 flex-1">
                                    {{ Str::limit($mission->purpose, 40) }}
                                </h5>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold ml-2
                                @if ($mission->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($mission->status == 'approved') bg-green-100 text-green-800
                                @elseif($mission->status == 'completed') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($mission->status) }}
                                </span>
                            </div>

                            <h6 class="text-gray-600 mb-3 flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                To: {{ $mission->destination }}
                            </h6>

                            <p class="text-sm text-gray-500 flex items-center">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                {{ $mission->departure_date->format('M d, Y') }} -
                                {{ $mission->returning_date->format('M d, Y') }}
                                <span class="ml-2 px-2 py-1 bg-gray-100 rounded text-xs">({{ $mission->duration }}
                                    days)</span>
                            </p>

                            {{-- ✅ Report Status Indicator --}}
                            @if(Auth::user()->role === 'Teacher' || Auth::user()->role === 'Daf')
                            @if($mission->reports && $mission->reports->count() > 0)
                                <div class="mt-3 flex items-center gap-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-file-alt mr-1"></i>
                                        {{ $mission->reports->count() }} Report(s) Submitted
                                    </span>
                                    <a href="{{ route('reports.show', $mission->reports->first()) }}" 
                                       class="text-xs text-blue-600 hover:text-blue-800 underline">
                                        View Latest
                                    </a>
                                </div>
                            @endif
                            @endif

                            {{-- ✅ Action buttons --}}
                            <div class="flex justify-between items-center mt-4 gap-2 flex-wrap">
                                <a href="{{ route('missions.show', $mission) }}"
                                    class="inline-flex items-center px-4 py-2 bg-white border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                    <i class="fas fa-eye mr-2"></i>
                                    View Details
                                </a>

                                {{-- ✅ Make Report Button - Only for Teachers on approved/completed missions --}}
                                @if (Auth::user()->role === 'Teacher' && in_array($mission->status, ['approved', 'completed']))
                                    <a href="{{ route('reports.create', $mission) }}"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 shadow-sm">
                                        <i class="fas fa-file-alt mr-2"></i>
                                        Make Report
                                    </a>
                                @endif

                                {{-- ✅ Approval Buttons by Role --}}
                                @if (Auth::user()->role === 'Coporo' && $mission->coporo_approval === 'pending')
                                    <form method="POST" action="{{ route('missions.approve', [$mission, 'coporo']) }}"
                                        class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                            <i class="fas fa-check mr-2"></i>
                                            Approve
                                        </button>
                                    </form>
                                @endif

                                @if (Auth::user()->role === 'Teacher' && $mission->teacher_approval === 'pending')
                                    <form method="POST" action="{{ route('missions.approve', [$mission, 'teacher']) }}"
                                        class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                            <i class="fas fa-check mr-2"></i>
                                            Approve
                                        </button>
                                    </form>
                                @endif

                                @if (Auth::user()->role === 'Supervisor' && $mission->supervisor_approval === 'pending')
                                    <form method="POST" action="{{ route('missions.approve', [$mission, 'Supervisor']) }}"
                                        class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                            <i class="fas fa-check mr-2"></i>
                                            Approve
                                        </button>
                                    </form>
                                @endif

                                @if (Auth::user()->role === 'Destination' && $mission->destination_approval === 'pending')
                                    <form method="POST"
                                        action="{{ route('missions.approve', [$mission, 'destination']) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            Confirm
                                        </button>
                                    </form>
                                @endif
                            </div>

                            {{-- ✅ Approval Status Summary --}}
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $mission->coporo_approval === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    <i class="fas fa-user-tie mr-1"></i>
                                    CSDM: {{ ucfirst($mission->coporo_approval) }}
                                </span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $mission->teacher_approval === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    <i class="fas fa-chalkboard-teacher mr-1"></i>
                                    Field Agent: {{ ucfirst($mission->teacher_approval) }}
                                </span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $mission->supervisor_approval === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    <i class="fas fa-user-shield mr-1"></i>
                                    Supervisor: {{ ucfirst($mission->supervisor_approval) }}
                                </span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $mission->destination_approval === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    Destination: {{ ucfirst($mission->destination_approval) }}
                                </span>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 rounded-b-lg">
                            <div class="flex justify-between items-center">
                                <small class="text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    Created: {{ $mission->created_at->diffForHumans() }}
                                </small>
                                @if($mission->reports && $mission->reports->count() > 0)
                                    <small class="text-green-600 flex items-center font-medium">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Report Submitted
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination if needed --}}
            {{-- <div class="mt-6">
                {{ $missions->links() }}
            </div> --}}
        @else
            <div class="text-center py-16 bg-white rounded-lg shadow-md">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <h4 class="text-2xl font-semibold text-gray-700 mb-2">No missions found</h4>
                @if (Auth::user()->role === 'Administrator')
                    <p class="text-gray-500 mb-4">You haven't created any mission authorizations yet.</p>
                    <a href="{{ route('missions.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus mr-2"></i> Create Your First Mission
                    </a>
                @else
                    <p class="text-gray-500">No missions assigned to you yet.</p>
                @endif
            </div>
        @endif
    </div>
@endsection