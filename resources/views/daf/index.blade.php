@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>My Mission Authorizations</h2>
                {{-- <a href="{{ route('missions.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> New Mission
                </a> --}}
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($missions->count() > 0)
                <div class="row">
                    @foreach($missions as $mission)
                        <div class="col-md-6 mb-4">
                            <div class="card mission-card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title">{{ Str::limit($mission->purpose, 40) }}</h5>
                                        <span class="badge 
                                            @if($mission->status == 'pending') bg-warning
                                            @elseif($mission->status == 'approved') bg-info
                                            @elseif($mission->status == 'completed') bg-success
                                            @else bg-secondary @endif status-badge">
                                            {{ ucfirst($mission->status) }}
                                        </span>
                                    </div>
                                    <h6 class="card-subtitle mb-2 text-muted">To: {{ $mission->destination }}</h6>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-alt me-1"></i> 
                                            {{ $mission->departure_date->format('M d, Y') }} - {{ $mission->returning_date->format('M d, Y') }}
                                            ({{ $mission->duration }} days)
                                        </small>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('missions.show', $mission) }}" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                        <div>
                                            @if($mission->supervisorConfirmation)
                                                <span class="badge bg-success me-1" data-bs-toggle="tooltip" title="Supervisor Approved">
                                                    <i class="fas fa-check-circle"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-secondary me-1" data-bs-toggle="tooltip" title="Pending Supervisor Approval">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            @endif
                                            
                                            @if($mission->destinationConfirmation)
                                                <span class="badge bg-success" data-bs-toggle="tooltip" title="Destination Confirmed">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>
                                            @else
                                                <span class="badge bg-secondary" data-bs-toggle="tooltip" title="Pending Destination Confirmation">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <small class="text-muted">Created: {{ $mission->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- <div class="d-flex justify-content-center mt-4">
                    {{ $missions->links() }}
                </div> --}}
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h4>No missions found</h4>
                    <p class="text-muted">You haven't created any mission authorizations yet.</p>
                   
                </div>
            @endif
        </div>
    </div>
</div>
@endsection