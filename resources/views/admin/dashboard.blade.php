@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
@include('admin.partials.yzen-dashboard-content')
@endsection

@section('scripts')
<script src="{{ asset('admin_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script>
    window.__performanceChart = @json($performanceChart ?? ['default' => '1Y', 'periods' => []]);
</script>
<script src="{{ asset('admin_assets/assets/js/hrm-dashboard.js') }}"></script>
@endsection
