@extends('admin.layout')
@section('title', 'Unauthorized')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-body text-center py-5">
                    <div class="avatar avatar-xxl bg-danger-transparent text-danger mx-auto mb-3">
                        <i class="ri-shield-cross-line fs-24"></i>
                    </div>
                    <h4 class="fw-semibold mb-2">403 — Unauthorized</h4>
                    <p class="text-muted mb-4">You do not have permission to access this page or perform this action.</p>
                    <a href="{{ url()->previous() }}" class="btn btn-primary btn-wave">Go Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
