@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('missions.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Missions
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-file-alt"></i> Create Mission Report
            </h2>
        </div>

        <!-- Mission Info -->
        <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Mission Purpose</p>
                    <p class="font-semibold text-gray-900">{{ $mission->purpose }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Destination</p>
                    <p class="font-semibold text-gray-900">{{ $mission->destination }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Mission ID</p>
                    <p class="font-mono text-sm bg-white px-2 py-1 rounded border border-gray-300 inline-block">
                        #{{ str_pad($mission->id, 6, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Duration</p>
                    <p class="font-semibold text-gray-900">
                        {{ $mission->departure_date->format('M d, Y') }} - {{ $mission->returning_date->format('M d, Y') }}
                        <span class="text-sm text-gray-600">({{ $mission->duration }} days)</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('reports.store', $mission) }}" method="POST" class="p-6">
            @csrf
            
            <input type="hidden" name="mission_id" value="{{ $mission->id }}">

            <div class="mb-6">
                <label for="report_content" class="block text-sm font-semibold text-gray-700 mb-2">
                    Mission Report <span class="text-red-500">*</span>
                </label>
                <p class="text-sm text-gray-600 mb-3">
                    Please provide a detailed report of your mission activities, accomplishments, and any relevant observations.
                </p>
                
                <!-- Text Editor Toolbar -->
                <div class="border border-gray-300 rounded-t-lg bg-gray-50 px-3 py-2 flex flex-wrap gap-2">
                    <button type="button" onclick="formatText('bold')" class="px-2 py-1 hover:bg-gray-200 rounded" title="Bold">
                        <i class="fas fa-bold"></i>
                    </button>
                    <button type="button" onclick="formatText('italic')" class="px-2 py-1 hover:bg-gray-200 rounded" title="Italic">
                        <i class="fas fa-italic"></i>
                    </button>
                    <button type="button" onclick="formatText('underline')" class="px-2 py-1 hover:bg-gray-200 rounded" title="Underline">
                        <i class="fas fa-underline"></i>
                    </button>
                    <div class="border-l border-gray-300 mx-1"></div>
                    <button type="button" onclick="insertList('ul')" class="px-2 py-1 hover:bg-gray-200 rounded" title="Bullet List">
                        <i class="fas fa-list-ul"></i>
                    </button>
                    <button type="button" onclick="insertList('ol')" class="px-2 py-1 hover:bg-gray-200 rounded" title="Numbered List">
                        <i class="fas fa-list-ol"></i>
                    </button>
                    <div class="border-l border-gray-300 mx-1"></div>
                    <button type="button" onclick="insertHeading()" class="px-2 py-1 hover:bg-gray-200 rounded" title="Heading">
                        <i class="fas fa-heading"></i>
                    </button>
                </div>

                <textarea 
                    name="report_content" 
                    id="report_content" 
                    rows="15" 
                    class="w-full px-4 py-3 border border-t-0 border-gray-300 rounded-b-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-y @error('report_content') border-red-500 @enderror"
                    placeholder="Enter your mission report here...&#10;&#10;Example:&#10;Mission Objectives:&#10;- Objective 1&#10;- Objective 2&#10;&#10;Activities Performed:&#10;...&#10;&#10;Outcomes and Results:&#10;...&#10;&#10;Recommendations:&#10;..."
                >{{ old('report_content') }}</textarea>
                
                @error('report_content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <div class="mt-2 flex justify-between items-center">
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-info-circle"></i> Minimum 50 characters required
                    </p>
                    <p class="text-sm text-gray-600" id="char-count">
                        <span id="current-count">0</span> characters
                    </p>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('missions.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Submit Report
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Character counter
const textarea = document.getElementById('report_content');
const currentCount = document.getElementById('current-count');

textarea.addEventListener('input', function() {
    currentCount.textContent = this.value.length;
});

// Initialize count
currentCount.textContent = textarea.value.length;

// Text formatting functions
function formatText(command) {
    const textarea = document.getElementById('report_content');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selectedText = textarea.value.substring(start, end);
    
    if (selectedText) {
        let formattedText = '';
        switch(command) {
            case 'bold':
                formattedText = `**${selectedText}**`;
                break;
            case 'italic':
                formattedText = `*${selectedText}*`;
                break;
            case 'underline':
                formattedText = `__${selectedText}__`;
                break;
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
        textarea.setSelectionRange(start, start + formattedText.length);
    }
}

function insertList(type) {
    const textarea = document.getElementById('report_content');
    const start = textarea.selectionStart;
    const listItem = type === 'ul' ? '- Item\n' : '1. Item\n';
    
    textarea.value = textarea.value.substring(0, start) + listItem + textarea.value.substring(start);
    textarea.focus();
}

function insertHeading() {
    const textarea = document.getElementById('report_content');
    const start = textarea.selectionStart;
    const heading = '## Heading\n';
    
    textarea.value = textarea.value.substring(0, start) + heading + textarea.value.substring(start);
    textarea.focus();
}
</script>
@endsection