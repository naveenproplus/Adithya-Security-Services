<div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
</div>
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
                                                {{ $stats['security_personnel'] ?? '—' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    <span class="text-primary me-1 fw-semibold d-inline-flex align-items-center">
                                                        <i class="ti ti-trending-up me-1 fw-semibold align-middle">
                                                        </i>
                                                        0.45%
                                                    </span>
                                                    this month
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
                                                {{ $stats['present_today'] ?? '—' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    <span class="text-primary me-1 fw-medium d-inline-flex align-items-center">
                                                        <i class="ti ti-trending-up me-1 fw-semibold align-middle">
                                                        </i>
                                                        4.43%
                                                    </span>
                                                    this month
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
                                                Agents
                                            </span>
                                            <h4 class="fw-semibold my-2 lh-1">
                                                {{ $stats['agents'] ?? '—' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    <span class="text-primary me-1 fw-medium d-inline-flex align-items-center">
                                                        <i class="ti ti-trending-up me-1 fw-semibold align-middle">
                                                        </i>
                                                        1.25%
                                                    </span>
                                                    this month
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
                                                {{ $stats['absent_today'] ?? '—' }}
                                            </h4>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="fs-12 d-block text-muted">
                                                    <span class="text-danger me-1 fw-medium d-inline-flex align-items-center">
                                                        <i class="ti ti-trending-down me-1 fw-semibold align-middle">
                                                        </i>
                                                        2.97%
                                                    </span>
                                                    this month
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
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light">
                                    1W
                                </button>
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light">
                                    1M
                                </button>
                                <button type="button" class="btn btn-secondary-light btn-sm btn-wave waves-effect waves-light">
                                    6M
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm btn-wave waves-effect waves-light">
                                    1Y
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row p-3 border rounded mx-1 mb-4 custom-hrm-chart gap-3">
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            8.56k
                                        </span>
                                        <span class="badge bg-primary-transparent text-primary rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-up me-1 fs-12">
                                            </i>
                                            0.25%
                                        </span>
                                    </div>
                                    <div>
                                        Designing
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            $38.15k
                                        </span>
                                        <span class="badge bg-primary-transparent text-primary rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-up me-1 fs-12">
                                            </i>
                                            0.33%
                                        </span>
                                    </div>
                                    <div>
                                        Developig
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            $58.5k
                                        </span>
                                        <span class="badge bg-danger-transparent text-danger rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-down me-1 fs-12">
                                            </i>
                                            0.15%
                                        </span>
                                    </div>
                                    <div>
                                        Marketing
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-4">
                                    <div class="mb-1">
                                        <span class="mt-1 fs-16 fw-semibold">
                                            $58.5k
                                        </span>
                                        <span class="badge bg-danger-transparent text-danger rounded-pill mx-1">
                                            <i class="ti ti-arrow-narrow-down me-1 fs-12">
                                            </i>
                                            0.15%
                                        </span>
                                    </div>
                                    <div>
                                        Testing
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
            <div class="card custom-card hrm-banner-card">
                <div class="img-container">
                    <img src="{{ asset('admin_assets/assets/images/media/backgrounds/6.png') }}">
                </div>
                <div class="card-body p-4 position-relative z-3">
                    <div class="row">
                        <div class="col-xl-9">
                            <div>
                                <h5 class="mb-2 fw-semibold">
                                    Congratulations !
                                </h5>
                                <p class="mb-3">
                                    We are proud to announce the successful 13 major projects.
                                </p>
                                <a href="javascript:void(0);" class="fw-semibold text-secondary text-decoration-underline">
                                    Overall Percentage
                                    <i class="ti ti-arrow-narrow-right">
                                    </i>
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <img src="{{ asset('admin_assets/assets/images/media/media-93.png') }}" alt="img" class="dash-img d-sm-block d-none">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card custom-card">
                <div class="card-header justify-content-between pb-2">
                    <div class="card-title">
                        Recruitment Pipeline
                    </div>
                    <a href="javascript:void(0);" class="fs-12 text-muted fw-medium d-inline-flex align-items-center">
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
                                        Total Applications
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-primary-transparent">
                                        3.5%
                                    </span>
                                    <div class="fw-semibold">
                                        $25,000
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary progress-bar-striped" style="width: 95%">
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
                                        Interviewed
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-secondary-transparent">
                                        2.8%
                                    </span>
                                    <div class="fw-semibold">
                                        $15,000
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-secondary progress-bar-striped" style="width: 85%">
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
                                        Shortlisted
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-danger-transparent">
                                        3.0%
                                    </span>
                                    <div class="fw-semibold">
                                        $6,500
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-danger progress-bar-striped" style="width: 75%">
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
                                        Rejected
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-warning-transparent">
                                        2.5%
                                    </span>
                                    <div class="fw-semibold">
                                        $4,000
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-warning progress-bar-striped" style="width: 65%">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="lh-1">
                                        <span class="avatar avatar-sm avatar-rounded bg-info-transparent">
                                            <i class="ti ti-file-off fs-18">
                                            </i>
                                        </span>
                                    </div>
                                    <div class="fw-semibold">
                                        Blocked
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="badge bg-info-transparent">
                                        4.0%
                                    </span>
                                    <div class="fw-semibold">
                                        $8,000
                                    </div>
                                </div>
                            </div>
                            <div class="progress progress-xs" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-info progress-bar-striped" style="width: 45%">
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-1 -->
    <!-- Start:: row-2 -->
    <div class="row">
        <div class="col-xxl-3 col-xl-6">
            <div class="card custom-card">
                <div class="card-header justify-content-between pb-2">
                    <div class="card-title">
                        Hiring Sources
                    </div>
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="btn btn-primary-light btn-sm btn-wave waves-effect waves-light" data-bs-toggle="dropdown" aria-expanded="false">
                            Sort By
                            <i class="ri-arrow-down-s-line align-middle ms-1 d-inline-block">
                            </i>
                        </a>
                        <ul class="dropdown-menu" role="menu">
                            <li>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    New
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    Popular
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="javascript:void(0);">
                                    Relevant
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body py-0">
                    <div id="hiring-source">
                    </div>
                    <div class="row row-cols-12 mt-3 border-top">
                        <div class="col px-0 py-2 border-end">
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="ri-dashboard-fill p-2 fs-15 bg-primary-transparent rounded-circle lh-1 align-middle">
                                    </i>
                                </div>
                                <div class="text-muted fs-12 mb-1 hrm-jobs-legend jobboards d-inline-block ms-2">
                                    Job Boards
                                </div>
                                <div>
                                    <span class="fs-16 fw-semibold">
                                        18235
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col px-0 py-2 border-end">
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="ri-exchange-funds-line p-2 fs-15 bg-secondary-transparent rounded-circle lh-1 align-middle">
                                    </i>
                                </div>
                                <div class="text-muted fs-12 mb-1 hrm-jobs-legend referrals d-inline-block ms-2">
                                    Referrals
                                </div>
                                <div>
                                    <span class="fs-16 fw-semibold">
                                        12743
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col px-0 py-2 border-end">
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="ri-record-circle-line p-2 fs-15 bg-danger-transparent rounded-circle lh-1 align-middle">
                                    </i>
                                </div>
                                <div class="text-muted fs-12 mb-1 hrm-jobs-legend socialmedia d-inline-block ms-2">
                                    Media
                                </div>
                                <div>
                                    <span class="fs-16 fw-semibold">
                                        8369
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col px-0 py-2">
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="ri-building-2-line p-2 fs-15 bg-warning-transparent rounded-circle lh-1 align-middle">
                                    </i>
                                </div>
                                <div class="text-muted fs-12 mb-1 hrm-jobs-legend campus d-inline-block ms-2">
                                    Campus
                                </div>
                                <div>
                                    <span class="fs-16 fw-semibold">
                                        7543
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6">
            <div class="card custom-card">
                <div class="card-header pb-2 justify-content-between">
                    <div class="card-title">
                        Upcoming Interviews
                    </div>
                    <a href="javascript:void(0);" class="fs-12 text-muted fw-medium d-inline-flex align-items-center">
                        View All
                        <i class="ti ti-arrow-narrow-right ms-1">
                        </i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush my-1">
                        <li class="list-group-item d-flex gap-2 align-items-center flex-wrap">
                            <span class="avatar avatar-rounded flex-shrink-0 avatar-md p-1 bg-primary-transparent">
                                <img src="{{ asset('admin_assets/assets/images/faces/2.jpg') }}" alt="">
                            </span>
                            <div class="d-flex justifycontent-between align-items-center flex-grow-1">
                                <div class="flex-grow-1">
                                    <strong>
                                        John Doe
                                    </strong>
                                    <br>
                                    <small class="text-muted fs-13">
                                        Position: Software Engineer
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-medium fs-12 ms-auto">
                                        <i class="ri-calendar-check-line text-secondary fs-14 me-1 mb-1">
                                        </i>
                                        30 Oct,2024
                                    </div>
                                    <span class="badge bg-primary-transparent fs-11 fw-medium float-end">
                                        10:30 PM
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex gap-2 align-items-center flex-wrap">
                            <span class="avatar avatar-rounded flex-shrink-0 avatar-md p-1 bg-secondary-transparent">
                                <img src="{{ asset('admin_assets/assets/images/faces/12.jpg') }}" alt="">
                            </span>
                            <div class="d-flex justifycontent-between align-items-center flex-grow-1">
                                <div class="flex-grow-1">
                                    <strong>
                                        Jane Smith
                                    </strong>
                                    <br>
                                    <small class="text-muted fs-13">
                                        Position: Marketing Manager
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-medium fs-12 ms-auto">
                                        <i class="ri-calendar-check-line text-secondary fs-14 me-1 mb-1">
                                        </i>
                                        02 Nov,2024
                                    </div>
                                    <span class="badge bg-secondary-transparent fs-11 fw-medium float-end">
                                        1:42 PM
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex gap-2 align-items-center flex-wrap">
                            <span class="avatar avatar-rounded flex-shrink-0 avatar-md p-1 bg-danger-transparent">
                                <img src="{{ asset('admin_assets/assets/images/faces/3.jpg') }}" alt="">
                            </span>
                            <div class="d-flex justifycontent-between align-items-center flex-grow-1">
                                <div class="flex-grow-1">
                                    <strong>
                                        Michael Johnson
                                    </strong>
                                    <br>
                                    <small class="text-muted fs-13">
                                        Position: UX Designer
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-medium fs-12 ms-auto">
                                        <i class="ri-calendar-check-line text-secondary fs-14 me-1 mb-1">
                                        </i>
                                        08 Nov,2024
                                    </div>
                                    <span class="badge bg-danger-transparent fs-11 fw-medium float-end">
                                        9:32 AM
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex gap-2 align-items-center flex-wrap">
                            <span class="avatar avatar-rounded flex-shrink-0 avatar-md p-1 bg-warning-transparent">
                                <img src="{{ asset('admin_assets/assets/images/faces/13.jpg') }}" alt="">
                            </span>
                            <div class="d-flex justifycontent-between align-items-center flex-grow-1">
                                <div class="flex-grow-1">
                                    <strong>
                                        Emily Brown
                                    </strong>
                                    <br>
                                    <small class="text-muted fs-13">
                                        Position: Data Analyst
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-medium fs-12 ms-auto">
                                        <i class="ri-calendar-check-line text-secondary fs-14 me-1 mb-1">
                                        </i>
                                        10 Nov,2024
                                    </div>
                                    <span class="badge bg-warning-transparent fs-11 fw-medium float-end">
                                        10:23 PM
                                    </span>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item d-flex gap-2 align-items-center flex-wrap">
                            <span class="avatar avatar-rounded flex-shrink-0 avatar-md p-1 bg-info-transparent">
                                <img src="{{ asset('admin_assets/assets/images/faces/1.jpg') }}" alt="">
                            </span>
                            <div class="d-flex justifycontent-between align-items-center flex-grow-1">
                                <div class="flex-grow-1">
                                    <strong>
                                        David Lee
                                    </strong>
                                    <br>
                                    <small class="text-muted fs-13">
                                        Position: Sales Associate
                                    </small>
                                </div>
                                <div>
                                    <div class="fw-medium fs-12 ms-auto">
                                        <i class="ri-calendar-check-line text-secondary fs-14 me-1 mb-1">
                                        </i>
                                        11 Nov,2024
                                    </div>
                                    <span class="badge bg-info-transparent fs-11 fw-medium float-end">
                                        02:13 PM
                                    </span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">
                        LEAVE REQUESTS
                    </div>
                    <a href="javascript:void(0);" class="fs-12 text-muted">
                        View All
                        <i class="ti ti-arrow-narrow-right ms-1">
                        </i>
                    </a>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-unstyled hrm-leave-requests-list">
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-primary border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/16.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        Sarah Taylor
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Bereavement Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-secondary border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/1.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        John Doe
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Compassionate Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-danger border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/3.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        Jane Smith
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Study/Training Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-warning border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/4.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        Robert White
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Jury Duty Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-info border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/5.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        Emily Clark
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Casual Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="stretched-link">
                            </a>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <span class="avatar avatar-md p-1 border border-pink border-opacity-25">
                                    <img src="{{ asset('admin_assets/assets/images/faces/5.jpg') }}" alt="">
                                </span>
                                <div class="flex-grow-1">
                                    <span class="fw-medium fs-14">
                                        Alex Johnson
                                    </span>
                                    <span class="d-block text-muted fs-13">
                                        Emergency Leave
                                    </span>
                                </div>
                                <div class="btn-list">
                                    <button class="btn btn-sm btn-primary-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Accept" data-bs-original-title="Accept">
                                        <i class="ri-check-line">
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-danger-light btn-icon btn-wave waves-effect waves-light" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" aria-label="Reject" data-bs-original-title="Reject">
                                        <i class="ri-close-fill">
                                        </i>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">
                        Meetings Schedule
                    </div>
                    <button class="btn btn-sm btn-wave btn-primary-light waves-effect waves-light">
                        View All
                    </button>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-unstyled mb-0 schedule-list">
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-danger-transparent">
                                        <i class="ri-vidicon-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Lead Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        03 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-secondary-transparent">
                                        <i class="ri-phone-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Project Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        04 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-danger-transparent">
                                        <i class="ri-vidicon-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Team Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        05 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-secondary-transparent">
                                        <i class="ri-phone-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Client Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        06 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-secondary-transparent">
                                        <i class="ri-phone-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Client Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        06 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="lh-1">
                                    <span class="avatar avatar-md bg-secondary-transparent">
                                        <i class="ri-phone-line fs-18">
                                        </i>
                                    </span>
                                </div>
                                <div class="flex-fill ms-3">
                                    <p class="fw-semibold mb-0">
                                        Project Meeting
                                    </p>
                                    <p class="fs-13 text-muted mb-0">
                                        04 Feb(9.00am-10.00am)
                                    </p>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm">
                                        Join Now
                                    </button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-2 -->
    <!-- Start:: row-3 -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">
                        Employees List
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <div>
                            <input class="form-control form-control-sm" type="text" placeholder="Search Here" aria-label=" example">
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="btn btn-sm btn-primary" data-bs-toggle="dropdown" aria-expanded="false">
                                Sort By
                                <i class="ri-arrow-down-s-line align-middle ms-1">
                                </i>
                            </a>
                            <ul class="dropdown-menu" role="menu">
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        New
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        Popular
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);">
                                        Relevant
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center">
                                        S.No
                                    </th>
                                    <th scope="col">
                                        Employee Name
                                    </th>
                                    <th scope="col">
                                        Employee Id
                                    </th>
                                    <th scope="col">
                                        Designation
                                    </th>
                                    <th scope="col">
                                        Email
                                    </th>
                                    <th scope="col">
                                        Status
                                    </th>
                                    <th scope="col">
                                        Contact
                                    </th>
                                    <th scope="col">
                                        Salary
                                    </th>
                                    <th scope="col">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">
                                        01
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('admin_assets/assets/images/faces/1.jpg') }}" class="avatar avatar-sm" alt="">
                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                <div class="">
                                                    <a href="javascript:void(0);" class="fs-13 fw-medium">
                                                        Richard Dom
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-primary fs-14">
                                            #Spt00120
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            Team Leader
                                        </span>
                                    </td>
                                    <td>
                                        richard116@demo.com
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-transparent">
                                            Active
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            +0987654321
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            $15,000
                                        </span>
                                    </td>
                                    <td>
                                        <div class="g-2">
                                            <a aria-label="anchor" class="btn  btn-primary-light btn-sm" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="ri-pencil-line fs-14">
                                                </span>
                                            </a>
                                            <a aria-label="anchor" class="btn btn-danger-light btn-sm ms-2" data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                <span class="ri-delete-bin-7-line fs-14">
                                                </span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        02
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('admin_assets/assets/images/faces/2.jpg') }}" class="avatar avatar-sm" alt="">
                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                <div class="">
                                                    <a href="javascript:void(0);" class="fs-13 fw-medium">
                                                        Kakashra Sri
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-primary fs-14">
                                            #Spt00121
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            Web Developer
                                        </span>
                                    </td>
                                    <td>
                                        Kakashra987@demo.com
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-transparent">
                                            InActive
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            +0986548761
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            $20,000
                                        </span>
                                    </td>
                                    <td>
                                        <div class="g-2">
                                            <a aria-label="anchor" class="btn  btn-primary-light btn-sm" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="ri-pencil-line fs-14">
                                                </span>
                                            </a>
                                            <a aria-label="anchor" class="btn btn-danger-light btn-sm ms-2" data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                <span class="ri-delete-bin-7-line fs-14">
                                                </span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        03
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('admin_assets/assets/images/faces/3.jpg') }}" class="avatar avatar-sm" alt="">
                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                <div class="">
                                                    <a href="javascript:void(0);" class="fs-13 fw-medium">
                                                        Nikki Jey
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-primary fs-14">
                                            #Spt00122
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            Project Manager
                                        </span>
                                    </td>
                                    <td>
                                        Nikki654@demo.com
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-transparent">
                                            Active
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            +0986548787
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            $25,000
                                        </span>
                                    </td>
                                    <td>
                                        <div class="g-2">
                                            <a aria-label="anchor" class="btn  btn-primary-light btn-sm" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="ri-pencil-line fs-14">
                                                </span>
                                            </a>
                                            <a aria-label="anchor" class="btn btn-danger-light btn-sm ms-2" data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                <span class="ri-delete-bin-7-line fs-14">
                                                </span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        04
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('admin_assets/assets/images/faces/4.jpg') }}" class="avatar avatar-sm" alt="">
                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                <div class="">
                                                    <a href="javascript:void(0);" class="fs-13 fw-medium">
                                                        Sasukey Ahuhi
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-primary fs-14">
                                            #Spt00123
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            Project Manager
                                        </span>
                                    </td>
                                    <td>
                                        Sasukey986@demo.com
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-transparent">
                                            InActive
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            +0986548788
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            $30,000
                                        </span>
                                    </td>
                                    <td>
                                        <div class="g-2">
                                            <a aria-label="anchor" class="btn  btn-primary-light btn-sm" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="ri-pencil-line fs-14">
                                                </span>
                                            </a>
                                            <a aria-label="anchor" class="btn btn-danger-light btn-sm ms-2" data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                <span class="ri-delete-bin-7-line fs-14">
                                                </span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        05
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('admin_assets/assets/images/faces/5.jpg') }}" class="avatar avatar-sm" alt="">
                                            <div class="flex-1 flex-between pos-relative ms-2">
                                                <div class="">
                                                    <a href="javascript:void(0);" class="fs-13 fw-medium">
                                                        Xiong Yu
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-primary fs-14">
                                            #Spt00124
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            UI Developer
                                        </span>
                                    </td>
                                    <td>
                                        Xiongu987@demo.com
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-transparent">
                                            Active
                                        </span>
                                    </td>
                                    <td>
                                        <span class="">
                                            +0986548988
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">
                                            $35,000
                                        </span>
                                    </td>
                                    <td>
                                        <div class="g-2">
                                            <a aria-label="anchor" class="btn  btn-primary-light btn-sm" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="ri-pencil-line fs-14">
                                                </span>
                                            </a>
                                            <a aria-label="anchor" class="btn btn-danger-light btn-sm ms-2" data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                <span class="ri-delete-bin-7-line fs-14">
                                                </span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer border-top-0">
                    <div class="d-flex align-items-center">
                        <div>
                            Showing 5 Entries
                            <i class="bi bi-arrow-right ms-2 fw-medium">
                            </i>
                        </div>
                        <div class="ms-auto">
                            <nav aria-label="Page navigation" class="pagination-style-4">
                                <ul class="pagination mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="javascript:void(0);">
                                            Prev
                                        </a>
                                    </li>
                                    <li class="page-item active">
                                        <a class="page-link" href="javascript:void(0);">
                                            1
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="javascript:void(0);">
                                            2
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link text-primary" href="javascript:void(0);">
                                            next
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End:: row-3 -->
</div>
</div>
<!-- End::app-content -->
