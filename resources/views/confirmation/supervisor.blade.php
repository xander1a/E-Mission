@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- ✅ Success message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Approve Mission Authorization</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> 
                        You are approving a mission authorization for {{ $mission->user->name }}
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Mission Details</h5>
                            <p><strong>Purpose:</strong> {{ $mission->purpose }}</p>
                            <p><strong>Destination:</strong> {{ $mission->destination }}</p>
                            <p><strong>Dates:</strong> {{ $mission->departure_date->format('d/m/Y') }} 
                                to {{ $mission->returning_date->format('d/m/Y') }}</p>
                            <p><strong>Duration:</strong> {{ $mission->duration }} days</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('confirmations.supervisor.submit', $mission) }}">
                        @csrf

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

    @if(!$status)
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-check-circle me-1"></i> Approve Mission
        </button>
    @else
        <span class="badge bg-success p-2">
            <i class="fas fa-check-circle me-1"></i> Approved
        </span>
    @endif
</div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
