@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        @if($mission->destinationConfirmation)
                            Confirm Departure from Destination
                        @else
                            Confirm Arrival at Destination
                        @endif
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> 
                        @if($mission->destinationConfirmation)
                            You are confirming departure for {{ $mission->user->name }}'s mission
                        @else
                            You are confirming arrival for {{ $mission->user->name }}'s mission
                        @endif
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Mission Details</h5>
                            <p><strong>Purpose:</strong> {{ $mission->purpose }}</p>
                            <p><strong>Destination:</strong> {{ $mission->destination }}</p>
                            <p><strong>Person:</strong> {{ $mission->user->name }} ({{ $mission->user->function }})</p>
                            <p><strong>Planned Dates:</strong> {{ $mission->departure_date->format('d/m/Y') }} to {{ $mission->returning_date->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('confirmations.destination.submit', $mission) }}">
                        @csrf

                        @if($mission->destinationConfirmation)
                            <div class="mb-3">
                                <label for="departure_time" class="form-label">Departure Time *</label>
                                <input type="datetime-local" class="form-control @error('departure_time') is-invalid @enderror" 
                                    id="departure_time" name="departure_time" value="{{ old('departure_time') }}" required>
                                @error('departure_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="arrival_time" class="form-label">Arrival Time *</label>
                                <input type="datetime-local" class="form-control @error('arrival_time') is-invalid @enderror" 
                                    id="arrival_time" name="arrival_time" value="{{ old('arrival_time') }}" required>
                                @error('arrival_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="comments" class="form-label">Comments (Optional)</label>
                            <textarea class="form-control @error('comments') is-invalid @enderror" 
                                id="comments" name="comments" rows="3">{{ old('comments') }}</textarea>
                            @error('comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('missions.show', $mission) }}" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                @if($mission->destinationConfirmation)
                                    <i class="fas fa-sign-out-alt me-1"></i> Confirm Departure
                                @else
                                    <i class="fas fa-sign-in-alt me-1"></i> Confirm Arrival
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection