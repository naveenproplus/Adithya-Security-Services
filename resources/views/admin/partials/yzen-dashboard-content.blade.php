<div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
</div>
@php
    $totalMarked = (int) (($stats['present_today'] ?? 0) + ($stats['absent_today'] ?? 0));
    $presentRate = $totalMarked > 0 ? round((($stats['present_today'] ?? 0) / $totalMarked) * 100, 1) : 0;
    $absentRate = $totalMarked > 0 ? round((($stats['absent_today'] ?? 0) / $totalMarked) * 100, 1) : 0;
    $companyCount = isset($companySummary) ? $companySummary->count() : (int) ($stats['companies'] ?? 0);
    $topAgent = isset($agentSummary) ? $agentSummary->sortByDesc('present_count')->first() : null;
    $topPresent = (int) ($topAgent->present_count ?? 0);

    $employeeBase = max(1, (int) ($stats['security_personnel'] ?? 0));
    $agentBase = max(1, (int) ($stats['agents'] ?? 0));
    $companyBase = max(1, (int) ($stats['companies'] ?? 0));
@endphp
<div class="container-fluid">
    <!-- Start:: row-1 -->
    <div class="row">
        <div class="col-xxl-9">
            <div class="row">
                <div class="col-xl-3">
                    <div class="row">
                        <div class="col-xl-12 col-md-6">
                            <div class="card custom-card main-custom-card dashboard-main-card overflow-hidden primary">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-fill">
                                            <span class="fs-13 fw-medium">
                                                Security Personnel
                                            </span>
                                            <h4 class="fw-semibold my-2 lh-1">
                                                {{ $stats['security_personnel'] ?? 'Ã¢â‚¬â€' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    Active workforce
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="avatar avatar-md primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#000">
                                                    <g>
                                                        <rect fill="none" height="24" width="24" />
                                                    </g>
                                                    <g>
                                                        <g>
                                                            <path d="M12 4c-4.42 0-8 3.58-8 8 0 1.95.7 3.73 1.86 5.12C7.55 15.8 9.68 15 12 15s4.45.8 6.14 2.12C19.3 15.73 20 13.95 20 12c0-4.42-3.58-8-8-8zm0 9c-1.93 0-3.5-1.57-3.5-3.5S10.07 6 12 6s3.5 1.57 3.5 3.5S13.93 13 12 13z" enable-background="new" opacity=".8" fill="#fff" />
                                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-1.74 0-3.34-.56-4.65-1.5C8.66 17.56 10.26 17 12 17s3.34.56 4.65 1.5c-1.31.94-2.91 1.5-4.65 1.5zm6.14-2.88C16.45 15.8 14.32 15 12 15s-4.45.8-6.14 2.12C4.7 15.73 4 13.95 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8c0 1.95-.7 3.73-1.86 5.12z" />
                                                            <path d="M12 5.93c-1.93 0-3.5 1.57-3.5 3.5s1.57 3.5 3.5 3.5 3.5-1.57 3.5-3.5-1.57-3.5-3.5-3.5zm0 5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z" />
                                                        </g>
                                                    </g>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-6">
                            <div class="card custom-card main-custom-card dashboard-main-card overflow-hidden secondary">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-fill">
                                            <span class="fs-13 fw-medium">
                                                Present Today
                                            </span>
                                            <h4 class="fw-semibold my-2 lh-1">
                                                {{ $stats['present_today'] ?? 'Ã¢â‚¬â€' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    Coverage {{ $presentRate }}%
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="avatar avatar-md secondary">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#000">
                                                    <path d="M0 0h24v24H0V0z" fill="none" />
                                                    <path d="M19 5H5v14h14V5zm-7 1c1.65 0 3 1.35 3 3s-1.35 3-3 3-3-1.35-3-3 1.35-3 3-3zm6 12H6v-1.53c0-2.5 3.97-3.58 6-3.58s6 1.08 6 3.58V18z" opacity=".8" fill="#fff" />
                                                    <path d="M20.66 3.88c-.14-.21-.33-.4-.54-.54-.11-.07-.22-.13-.34-.18-.24-.1-.5-.16-.78-.16h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c.28 0 .54-.06.78-.16.12-.05.23-.11.34-.18.21-.14.4-.33.54-.54.21-.32.34-.71.34-1.12V5c0-.41-.13-.8-.34-1.12zM12 2.75c.22 0 .41.1.55.25.12.13.2.31.2.5 0 .41-.34.75-.75.75s-.75-.34-.75-.75c0-.19.08-.37.2-.5.14-.15.33-.25.55-.25zM19 19H5V5h14v14zm-7-7c1.65 0 3-1.35 3-3s-1.35-3-3-3-3 1.35-3 3 1.35 3 3 3zm0-2c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm0 2.88c-2.03 0-6 1.08-6 3.58V18h12v-1.53c0-2.51-3.97-3.59-6-3.59zM8.31 16c.69-.56 2.38-1.12 3.69-1.12s3.01.56 3.69 1.12H8.31z" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-6">
                            <div class="card custom-card main-custom-card dashboard-main-card overflow-hidden danger">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-fill">
                                            <span class="fs-13 fw-medium">
                                                Active Agents
                                            </span>
                                            <h4 class="fw-semibold my-2 lh-1">
                                                {{ $stats['agents'] ?? 'Ã¢â‚¬â€' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    Current active roster
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="avatar avatar-md danger">
                                                <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24" width="24px" fill="#000">
                                                    <g>
                                                        <rect fill="none" height="24" width="24" />
                                                    </g>
                                                    <g>
                                                        <path d="M12.22,19.85c-0.18,0.18-0.5,0.21-0.71,0c-0.18-0.18-0.21-0.5,0-0.71l3.39-3.39l-1.41-1.41l-3.39,3.39 c-0.19,0.2-0.51,0.19-0.71,0c-0.21-0.21-0.18-0.53,0-0.71l3.39-3.39l-1.41-1.41l-3.39,3.39c-0.18,0.18-0.5,0.21-0.71,0 c-0.19-0.19-0.19-0.51,0-0.71l3.39-3.39L9.24,10.1l-3.39,3.39c-0.18,0.18-0.5,0.21-0.71,0c-0.19-0.2-0.19-0.51,0-0.71L9.52,8.4 l1.87,1.86c0.95,0.95,2.59,0.94,3.54,0c0.98-0.98,0.98-2.56,0-3.54l-1.86-1.86l0.28-0.28c0.78-0.78,2.05-0.78,2.83,0l4.24,4.24 c0.78,0.78,0.78,2.05,0,2.83L12.22,19.85z" opacity=".8" fill="#fff" />
                                                        <path d="M12.22,19.85c-0.18,0.18-0.5,0.21-0.71,0c-0.18-0.18-0.21-0.5,0-0.71l3.39-3.39l-1.41-1.41l-3.39,3.39 c-0.19,0.2-0.51,0.19-0.71,0c-0.21-0.21-0.18-0.53,0-0.71l3.39-3.39l-1.41-1.41l-3.39,3.39c-0.18,0.18-0.5,0.21-0.71,0 c-0.19-0.19-0.19-0.51,0-0.71l3.39-3.39L9.24,10.1l-3.39,3.39c-0.18,0.18-0.5,0.21-0.71,0c-0.19-0.2-0.19-0.51,0-0.71L9.52,8.4 l1.87,1.86c0.95,0.95,2.59,0.94,3.54,0c0.98-0.98,0.98-2.56,0-3.54l-1.86-1.86l0.28-0.28c0.78-0.78,2.05-0.78,2.83,0l4.24,4.24 c0.78,0.78,0.78,2.05,0,2.83L12.22,19.85z M21.83,13.07c1.56-1.56,1.56-4.09,0-5.66l-4.24-4.24c-1.56-1.56-4.09-1.56-5.66,0 l-0.28,0.28l-0.28-0.28c-1.56-1.56-4.09-1.56-5.66,0L2.17,6.71c-1.42,1.42-1.55,3.63-0.4,5.19l1.45-1.45 C2.83,9.7,2.96,8.75,3.59,8.12l3.54-3.54c0.78-0.78,2.05-0.78,2.83,0l3.56,3.56c0.18,0.18,0.21,0.5,0,0.71 c-0.21,0.21-0.53,0.18-0.71,0L9.52,5.57l-5.8,5.79c-0.98,0.97-0.98,2.56,0,3.54c0.39,0.39,0.89,0.63,1.42,0.7 c0.07,0.52,0.3,1.02,0.7,1.42c0.4,0.4,0.9,0.63,1.42,0.7c0.07,0.52,0.3,1.02,0.7,1.42c0.4,0.4,0.9,0.63,1.42,0.7 c0.07,0.54,0.31,1.03,0.7,1.42c0.47,0.47,1.1,0.73,1.77,0.73c0.67,0,1.3-0.26,1.77-0.73L21.83,13.07z" />
                                                    </g>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-6">
                            <div class="card custom-card main-custom-card dashboard-main-card overflow-hidden warning">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-fill">
                                            <span class="fs-13 fw-medium">
                                                Absent Today
                                            </span>
                                            <h4 class="fw-semibold my-2 lh-1">
                                                {{ $stats['absent_today'] ?? 'Ã¢â‚¬â€' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    Absence {{ $absentRate }}%
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="avatar avatar-md warning">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#000">
                                                    <path d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M2 19h20V5H2v14zM14 6h7v5h-7V6zM9 6c1.65 0 3 1.35 3 3s-1.35 3-3 3-3-1.35-3-3 1.35-3 3-3zM3 16.59C3 14.08 6.97 13 9 13s6 1.08 6 3.58V18H3v-1.41z" opacity=".8" fill="#fff" />
                                                    <path d="M22 3H2C.9 3 0 3.9 0 5v14c0 1.1.9 2 2 2h20c1.1 0 1.99-.9 1.99-2L24 5c0-1.1-.9-2-2-2zm0 16H2V5h20v14zM21 6h-7v5h7V6zm-1 2l-2.5 1.75L15 8V7l2.5 1.75L20 7v1zM9 12c1.65 0 3-1.35 3-3s-1.35-3-3-3-3 1.35-3 3 1.35 3 3 3zm0-4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm6 8.59c0-2.5-3.97-3.58-6-3.58s-6 1.08-6 3.58V18h12v-1.41zM5.48 16c.74-.5 2.22-1 3.52-1s2.77.49 3.52 1H5.48z" />
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between align-items-center d-sm-flex d-block">
                            <div class="card-title mb-sm-0 mb-2">
                                Performance By Category
                            </div>
                            <div class="btn-group" role="group" aria-label="Performance period">
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light" data-performance-period="1W">
                                    1W
                                </button>
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light" data-performance-period="1M">
                                    1M
                                </button>
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light" data-performance-period="6M">
                                    6M
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm btn-wave waves-effect waves-light" data-performance-period="1Y">
                                    1Y
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row p-3 border rounded mx-1 mb-4 custom-hrm-chart gap-3">
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            {{ $stats['security_personnel'] ?? 0 }}
                                        </span>
                                        <span class="badge bg-primary-transparent text-primary rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-up me-1 fs-12">
                                            </i>
                                            Live
                                        </span>
                                    </div>
                                    <div>
                                        Security Personnel
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            {{ $stats['present_today'] ?? 0 }}
                                        </span>
                                        <span class="badge bg-primary-transparent text-primary rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-up me-1 fs-12">
                                            </i>
                                            {{ $presentRate }}%
                                        </span>
                                    </div>
                                    <div>
                                        Present Today
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            {{ $stats['absent_today'] ?? 0 }}
                                        </span>
                                        <span class="badge bg-danger-transparent text-danger rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-down me-1 fs-12">
                                            </i>
                                            {{ $absentRate }}%
                                        </span>
                                    </div>
                                    <div>
                                        Absent Today
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            {{ $stats['agents'] ?? 0 }}
                                        </span>
                                        <span class="badge bg-warning-transparent text-warning rounded-pill mx-1">
                                            <i class="ti ti-users me-1 fs-12">
                                            </i>
                                            Active
                                        </span>
                                    </div>
                                    <div>
                                        Agents
                                    </div>
                                </div>
                            </div>
                            <div id="performanceReport">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3">
            <div class="card custom-card">
                <div class="card-header justify-content-between pb-2">
                    <div class="card-title">
                        Operations Pipeline
                    </div>
                    <a href="{{ route('admin.attendance.index') }}" class="fs-12 text-muted fw-medium d-inline-flex align-items-center">
                        View All
                        <i class="ti ti-arrow-narrow-right ms-1">
                        </i>
                    </a>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-group mt-1">
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-primary-transparent">
                                            <i class="ti ti-file-text fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Security Personnel
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-primary-transparent">
                                        Live
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['security_personnel'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['security_personnel'] ?? 0) / $employeeBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary progress-bar-striped" style="width: {{ min(100, round((($stats['security_personnel'] ?? 0) / $employeeBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-secondary-transparent">
                                            <i class="ti ti-device-imac fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Present Today
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-secondary-transparent">
                                        {{ $presentRate }}%
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['present_today'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['present_today'] ?? 0) / $employeeBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-secondary progress-bar-striped" style="width: {{ min(100, round((($stats['present_today'] ?? 0) / $employeeBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-danger-transparent">
                                            <i class="ti ti-clipboard-plus fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Absent Today
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-danger-transparent">
                                        {{ $absentRate }}%
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['absent_today'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['absent_today'] ?? 0) / $employeeBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-danger progress-bar-striped" style="width: {{ min(100, round((($stats['absent_today'] ?? 0) / $employeeBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-warning-transparent">
                                            <i class="ti ti-file-x fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Active Agents
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-warning-transparent">
                                        Live
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['agents'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['agents'] ?? 0) / $agentBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-warning progress-bar-striped" style="width: {{ min(100, round((($stats['agents'] ?? 0) / $agentBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-teal-transparent">
                                            <i class="ti ti-building fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Active Companies
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-success-transparent">
                                        Live
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['companies'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['companies'] ?? 0) / $companyBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-success progress-bar-striped" style="width: {{ min(100, round((($stats['companies'] ?? 0) / $companyBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-info-transparent">
                                            <i class="ti ti-calendar-check fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Present Today
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-info-transparent">
                                        Top {{ $topPresent }}
                                    </span>
                                    <div class="fw-semibold">
                                        {{ $stats['present_today'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="{{ min(100, round((($stats['present_today'] ?? 0) / $employeeBase) * 100)) }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-info progress-bar-striped" style="width: {{ min(100, round((($stats['present_today'] ?? 0) / $employeeBase) * 100)) }}%">
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-1 -->

    <!-- Start:: row-3 -->
    <div class="row">
        <div class="col-xxl-5">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">
                        Top 5 Agents
                    </div>
                    @can('View Agents')
                        <a href="{{ route('admin.agents.index') }}" class="btn btn-sm btn-primary btn-wave">
                            View All
                            <i class="ri-arrow-right-line align-middle ms-1"></i>
                        </a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Agent</th>
                                    <th class="text-center">Companies</th>
                                    <th class="text-center">Guards</th>
                                    <th class="text-center">Present</th>
                                    <th class="text-center">Absent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($agentSummary ?? [] as $index => $agent)
                                    <tr>
                                        <td class="text-center">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $agent->name }}</div>
                                            <div class="fs-12 text-muted">{{ $agent->mobile ?: '—' }}</div>
                                        </td>
                                        <td class="text-center">{{ $agent->company_count ?? 0 }}</td>
                                        <td class="text-center">{{ $agent->employee_count ?? 0 }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success-transparent text-success">{{ $agent->present_count ?? 0 }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger-transparent text-danger">{{ $agent->absent_count ?? 0 }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No agents found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer border-top-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <div>Showing top {{ ($agentSummary ?? collect())->count() }} agents</div>
                        @can('View Agents')
                            <div class="ms-auto">
                                <a href="{{ route('admin.agents.index') }}" class="btn btn-sm btn-primary-light btn-wave">
                                    Manage All Agents
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-7">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">
                        Top 5 Employees
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @can('View Security Employees')
                            <a href="{{ route('admin.security-employees.index') }}" class="btn btn-sm btn-primary btn-wave">
                                View All
                                <i class="ri-arrow-right-line align-middle ms-1"></i>
                            </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center">S.No</th>
                                    <th scope="col">Employee Name</th>
                                    <th scope="col">Company</th>
                                    <th scope="col">Assigned Agent</th>
                                    <th scope="col">Today's Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees ?? [] as $index => $employee)
                                    @php
                                        $todayAttendance = $employee->attendances->first();
                                        $todayStatus = $todayAttendance?->status;
                                        $todayShift = $todayAttendance?->shiftLabel();
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($employee->photo)
                                                    <img src="{{ Storage::url($employee->photo) }}" class="avatar avatar-sm rounded-circle" alt="{{ $employee->name }}" style="object-fit:cover;">
                                                @else
                                                    <span class="avatar avatar-sm bg-primary-transparent text-primary rounded-circle d-inline-flex align-items-center justify-content-center">
                                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                    </span>
                                                @endif
                                                <div class="ms-2">
                                                    <a href="{{ route('admin.security-employees.show', $employee) }}" class="fs-13 fw-medium">
                                                        {{ $employee->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $employee->company?->name ?: '—' }}</td>
                                        <td>{{ $employee->agent?->name ?? '—' }}</td>
                                        <td>
                                            @if($todayStatus === 'present')
                                                <span class="badge bg-success-transparent text-success">Present</span>
                                                @if($todayShift)
                                                    <span class="badge bg-info-transparent text-info ms-1">{{ $todayShift }}</span>
                                                @endif
                                            @elseif($todayStatus === 'absent')
                                                <span class="badge bg-danger-transparent text-danger">Absent</span>
                                            @else
                                                <span class="badge bg-secondary-transparent text-muted">Not Marked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="g-2">
                                                @can('View Security Employees')
                                                    <a href="{{ route('admin.security-employees.show', $employee) }}" class="btn btn-info-light btn-sm" title="View">
                                                        <span class="ri-eye-line fs-14"></span>
                                                    </a>
                                                @endcan
                                                @can('Edit Security Employees')
                                                    <a href="{{ route('admin.security-employees.edit', $employee) }}" class="btn btn-primary-light btn-sm ms-2" title="Edit">
                                                        <span class="ri-pencil-line fs-14"></span>
                                                    </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No security employees found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer border-top-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <div>Showing top {{ ($employees ?? collect())->count() }} employees</div>
                        @can('View Security Employees')
                            <div class="ms-auto">
                                <a href="{{ route('admin.security-employees.index') }}" class="btn btn-sm btn-primary-light btn-wave">
                                    Manage All Employees
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-3 -->

    <!-- Start:: row-4 company summary -->
    <div class="row">
        <div class="col-12">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">Today by Company</div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary-transparent">{{ $companyCount }} companies marked today</span>
                        @can('View Companies')
                            <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-primary-light btn-wave">
                                Manage Companies
                            </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Company</th>
                                    <th scope="col" class="text-center">Present</th>
                                    <th scope="col" class="text-center">Absent</th>
                                    <th scope="col" class="text-center">Total Marked</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($companySummary ?? [] as $row)
                                    <tr>
                                        <td class="fw-medium">{{ $row->company_name }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success-transparent">{{ (int) $row->present }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger-transparent">{{ (int) $row->absent }}</span>
                                        </td>
                                        <td class="text-center">{{ (int) $row->present + (int) $row->absent }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No attendance marked for any company today.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-4 -->
</div>
</div>
<!-- End::app-content -->
