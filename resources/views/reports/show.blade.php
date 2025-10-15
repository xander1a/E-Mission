@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('missions.show', $report->mission) }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Mission
        </a>
        
        
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2 flex items-center gap-3">
                        <i class="fas fa-file-alt"></i> Mission Report
                    </h1>
                    <p class="text-blue-100 text-sm">
                        Report ID: #{{ str_pad($report->id, 6, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="inline-block px-3 py-1 bg-green-500 text-white text-sm font-semibold rounded-full">
                        <i class="fas fa-check-circle mr-1"></i> Submitted
                    </span>
                    <p class="text-blue-100 text-sm mt-2">
                        {{ $report->created_at->format('M d, Y - h:i A') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Mission Details Section -->
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-600"></i> Mission Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Mission ID</p>
                    <p class="font-mono text-sm font-semibold text-gray-900">
                        #{{ str_pad($report->mission->id, 6, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Status</p>
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                        @if($report->mission->status == 'pending') bg-yellow-500 text-white
                        @elseif($report->mission->status == 'approved') bg-blue-400 text-white
                        @elseif($report->mission->status == 'completed') bg-green-500 text-white
                        @else bg-gray-500 text-white @endif">
                        {{ ucfirst($report->mission->status) }}
                    </span>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Purpose</p>
                    <p class="font-semibold text-gray-900">{{ $report->mission->purpose }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Destination</p>
                    <p class="font-semibold text-gray-900">
                        <i class="fas fa-map-marker-alt text-red-500 mr-1"></i>
                        {{ $report->mission->destination }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Departure Date</p>
                    <p class="font-semibold text-gray-900">
                        <i class="fas fa-calendar-alt text-blue-500 mr-1"></i>
                        {{ $report->mission->departure_date->format('M d, Y') }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Return Date</p>
                    <p class="font-semibold text-gray-900">
                        <i class="fas fa-calendar-check text-green-500 mr-1"></i>
                        {{ $report->mission->returning_date->format('M d, Y') }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Duration</p>
                    <p class="font-semibold text-gray-900">
                        <i class="fas fa-clock text-orange-500 mr-1"></i>
                        {{ $report->mission->duration }} days
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Submitted By</p>
                    <p class="font-semibold text-gray-900">
                        <i class="fas fa-user text-purple-500 mr-1"></i>
                        {{ $report->user->name }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Report Content Section -->
        <div class="px-6 py-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2 pb-3 border-b-2 border-blue-500">
                <i class="fas fa-file-contract text-blue-600"></i> Report Details
            </h3>
            
            <div class="prose prose-lg max-w-none">
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 shadow-sm">
                    <div class="text-gray-800 leading-relaxed whitespace-pre-wrap" style="font-size: 15px; line-height: 1.8;">{{ $report->content }}</div>
                </div>
            </div>
        </div>

        <!-- Footer Section -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex justify-between items-center text-sm text-gray-600">
                <div>
                    <i class="fas fa-calendar mr-1"></i>
                    <span class="font-medium">Created:</span> {{ $report->created_at->format('F d, Y \a\t h:i A') }}
                </div>
                @if($report->created_at != $report->updated_at)
                <div>
                    <i class="fas fa-edit mr-1"></i>
                    <span class="font-medium">Last Updated:</span> {{ $report->updated_at->format('F d, Y \a\t h:i A') }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Additional Actions -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center gap-3">
            <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
            <div>
                <p class="text-sm font-semibold text-blue-900">Need to make changes?</p>
                <p class="text-sm text-blue-700">You can edit this report or create a new version at any time.</p>
            </div>
        </div>
    </div>
</div>

<!-- Print Styles -->
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .max-w-5xl, .max-w-5xl * {
        visibility: visible;
    }
    .max-w-5xl {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    button, .flex.gap-2, .bg-blue-50.border {
        display: none !important;
    }
}
</style>
@endsection