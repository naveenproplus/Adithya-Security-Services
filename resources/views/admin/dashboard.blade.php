@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
    @include('admin.partials.yzen-dashboard-content')
@endsection

@push('scripts')
<script src="{{ asset('admin_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/hrm-dashboard.js') }}"></script>
@endpush
