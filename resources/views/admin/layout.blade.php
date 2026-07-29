<!DOCTYPE html>
<html lang="en"
      dir="ltr"
      data-nav-layout="vertical"
      data-theme-mode="light"
      data-header-styles="light"
      data-width="fullwidth"
      data-menu-styles="dark"
      data-toggled="close"
      data-bootstrap-ltr="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.min.css') }}"
      data-bootstrap-rtl="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.rtl.min.css') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Admin Panel'))</title>

    {{-- Brand favicon (Adithya shield) --}}
    <link rel="icon" href="{{ asset('admin_assets/assets/images/brand-logos/favicon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('admin_assets/assets/images/brand-logos/favicon.ico') }}" type="image/x-icon">

    {{-- Head scripts (exact YZEN order) --}}
    <script src="{{ asset('admin_assets/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/main.js') }}"></script>

    {{-- Styles (exact YZEN order) --}}
    <link id="style" href="{{ asset('admin_assets/assets/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/css/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/libs/node-waves/waves.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets/assets/libs/simplebar/simplebar.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/@simonwep/pickr/themes/nano.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}">

    {{-- App-only libs (Select2) — DataTable styles come from YZEN styles.css --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- Adithya brand: logo yellow primary; dark text on yellow buttons for contrast --}}
    <style>
        :root { --primary-rgb: 255, 204, 0; }
        .btn-primary,
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active,
        .btn-primary.active,
        .btn-check:checked + .btn-primary { color: #0a0a0a !important; }
        /* Prevent tiny horizontal overflow from DataTables bootstrap rows inside table-responsive */
        .table-responsive .dataTables_wrapper > .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .table thead th,
        table.dataTable > thead th,
        table.dataTable > thead .sorting,
        table.dataTable > thead .sorting_asc,
        table.dataTable > thead .sorting_desc,
        table.dataTable > thead .sorting_asc_disabled,
        table.dataTable > thead .sorting_desc_disabled {
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>

    @yield('styles')
    @stack('styles')
</head>
<body>
{{-- Start Switcher (required by custom.js / custom-switcher) --}}
@include('admin.partials.yzen-switcher')

{{-- Loader --}}
<div id="loader">
    <img src="{{ asset('admin_assets/assets/images/media/loader.svg') }}" alt="">
</div>

<div class="page">
    <x-admin-sidebar />

    <header class="app-header sticky" id="header">
        <div class="main-header-container container-fluid px-0">
            <div class="header-content-left">
                <div class="header-element">
                    <div class="horizontal-logo">
                        <a href="{{ route('admin.dashboard') }}" class="header-logo">
                            <img src="{{ asset('admin_assets/assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo" width="120">
                            <img src="{{ asset('admin_assets/assets/images/brand-logos/toggle-logo.png') }}" alt="logo" class="toggle-logo" width="120">
                            <img src="{{ asset('admin_assets/assets/images/brand-logos/desktop-dark.png') }}" alt="logo" class="desktop-dark" width="120">
                            <img src="{{ asset('admin_assets/assets/images/brand-logos/toggle-dark.png') }}" alt="logo" class="toggle-dark" width="120">
                        </a>
                    </div>
                </div>
                <div class="header-element mx-lg-0 mx-2">
                    <a aria-label="Hide Sidebar" class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle" data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
                </div>
            </div>
            <ul class="header-content-right">
                <li class="header-element header-theme-mode">
                    <a href="javascript:void(0);" class="header-link layout-setting">
                        <span class="light-layout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.5 14.078A8.557 8.557 0 0 1 9.922 2.5C5.668 3.497 2.5 7.315 2.5 11.873a9.627 9.627 0 0 0 9.627 9.627c4.558 0 8.376-3.168 9.373-7.422" color="currentColor" /></svg>
                        </span>
                        <span class="dark-layout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 12a5 5 0 1 1-10 0a5 5 0 0 1 10 0M12 2v1.5m0 17V22m7.07-2.929l-1.06-1.06M5.99 5.989L4.928 4.93M22 12h-1.5m-17 0H2m17.071-7.071l-1.06 1.06M5.99 18.011l-1.06 1.06" color="currentColor" /></svg>
                        </span>
                    </a>
                </li>
                <li class="header-element header-fullscreen">
                    <a onclick="openFullscreen();" href="javascript:void(0);" class="header-link">
                        <svg xmlns="http://www.w3.org/2000/svg" class="full-screen-open header-link-icon" width="1em" height="1em" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m12.567 7.934l2.742.1c.407.015.73.35.73.758v2.615m-5.5 2.027l5.044-5.018M2 17c0-1.886 0-2.828.586-3.414S4.114 13 6 13h1c1.886 0 2.828 0 3.414.586S11 15.114 11 17v1c0 1.886 0 2.828-.586 3.414S8.886 22 7 22H6c-1.886 0-2.828 0-3.414-.586S2 19.886 2 18zm0-8.5v2M14 2h-4m12 12v-4m-8.5 12h2M2.06 5.5c.154-1.066.453-1.821 1.036-2.404S4.434 2.214 5.5 2.06m13 0c1.066.154 1.821.453 2.404 1.036c.582.583.882 1.338 1.036 2.404m0 13c-.154 1.066-.454 1.821-1.036 2.404c-.583.582-1.338.882-2.404 1.036" color="currentColor" /></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="full-screen-close header-link-icon d-none" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="M2 10.002c.029-3.414.218-5.296 1.46-6.537C4.924 2 7.282 2 11.997 2s7.073 0 8.538 1.465S22 7.287 22 12.003c0 4.715 0 7.073-1.465 8.537c-1.241 1.242-3.123 1.431-6.537 1.46" /><path d="M4.999 13c-1.17.035-1.868.165-2.351.648s-.613 1.18-.648 2.35M8.001 13c1.17.035 1.868.165 2.351.648s.613 1.18.648 2.35m0 3.003c-.035 1.17-.165 1.868-.648 2.351s-1.18.613-2.35.648m-3.003 0c-1.17-.035-1.868-.165-2.351-.648s-.613-1.18-.648-2.35m14.413-7.996l-2.903-.066c-.432-.01-.777-.345-.782-.757l-.031-2.644m7.331-3.773l-6.747 6.601" /></g></svg>
                    </a>
                </li>
                <li class="header-element dropdown">
                    <a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <img src="{{ auth()->user()->profile_photo }}" alt="{{ auth()->user()->name }}" class="avatar avatar-xs">
                        </div>
                    </a>
                    <ul class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end" aria-labelledby="mainHeaderProfile">
                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.profile.index') }}"><i class="ti ti-user me-2 fs-16"></i>Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center w-100 border-0 bg-transparent"><i class="ti ti-logout me-2 fs-16"></i>Log Out</button>
                            </form>
                        </li>
                    </ul>
                </li>
                <li class="header-element">
                    <a href="javascript:void(0);" class="header-link switcher-icon" data-bs-toggle="offcanvas" data-bs-target="#switcher-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="m21.318 7.141l-.494-.856c-.373-.648-.56-.972-.878-1.101c-.317-.13-.676-.027-1.395.176l-1.22.344c-.459.106-.94.046-1.358-.17l-.337-.194a2 2 0 0 1-.788-.967l-.334-.998c-.22-.66-.33-.99-.591-1.178c-.261-.19-.609-.19-1.303-.19h-1.115c-.694 0-1.041 0-1.303.19c-.261.188-.37.518-.59 1.178l-.334.998a2 2 0 0 1-.789.967l-.337.195c-.418.215-.9.275-1.358.17l-1.22-.345c-.719-.203-1.078-.305-1.395-.176c-.318.129-.505.453-.878 1.1l-.493.857c-.35.608-.525.911-.491 1.234c.034.324.268.584.736 1.105l1.031 1.153c.252.319.431.875.431 1.375s-.179 1.056-.43 1.375l-1.032 1.152c-.468.521-.702.782-.736 1.105s.14.627.49 1.234l.494.857c.373.647.56.971.878 1.1s.676.028 1.395-.176l1.22-.344a2 2 0 0 1 1.359.17l.336.194c.36.23.636.57.788.968l.334.997c.22.66.33.99.591 1.18c.262.188.609.188 1.303.188h1.115c.694 0 1.042 0 1.303-.189s.371-.519.59-1.179l.335-.997c.152-.399.428-.738.788-.968l.336-.194c.42-.215.9-.276 1.36-.17l1.22.344c.718.204 1.077.306 1.394.177c.318-.13.505-.454.878-1.101l.493-.857c.35-.607.525-.91.491-1.234s-.268-.584-.736-1.105l-1.031-1.152c-.252-.32-.431-.875-.431-1.375s.179-1.056.43-1.375l1.032-1.153c.468-.52.702-.781.736-1.105s-.14-.626-.49-1.234" /><path d="M15.52 12a3.5 3.5 0 1 1-7 0a3.5 3.5 0 0 1 7 0" /></g></svg>
                    </a>
                </li>
            </ul>
        </div>
    </header>

    <div class="main-content app-content">
        @hasSection('breadcrumbs')
            <div class="container-fluid">
                @yield('breadcrumbs')
            </div>
        @endif
        @yield('content')
    </div>

    <x-admin-footer />
</div>

<div class="scrollToTop">
    <span class="arrow lh-1"><i class="ti ti-caret-up fs-20"></i></span>
</div>
<div id="responsive-overlay"></div>

{{-- YZEN footer scripts (exact template order) --}}
<script src="{{ asset('admin_assets/assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/defaultmenu.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/sticky.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/simplebar.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/custom.js') }}"></script>
<script src="{{ asset('admin_assets/assets/js/custom-switcher.min.js') }}"></script>

{{-- App-only scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 1500
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: @json(session('error')),
                showConfirmButton: false,
                timer: 1500
            });
        @endif

        if ($.fn.select2) {
            $('.select2').select2({ width: '100%' });
        }

        const centerStatusActionColumns = (tableElement) => {
            const $table = $(tableElement);
            if (!$table.length) return;

            const targetIndexes = [];
            $table.find('thead th').each(function (index) {
                const label = ($(this).text() || '').trim().toLowerCase();
                if (label === 'status' || label === 'action' || label === 'actions') {
                    targetIndexes.push(index);
                }
            });

            targetIndexes.forEach((index) => {
                const $headerCell = $table.find('thead th').eq(index);
                $headerCell.addClass('text-center').css('text-align', 'center');
                $headerCell.find('*').css('text-align', 'center');
                $table.find('tbody tr').each(function () {
                    $(this).find('td').eq(index).addClass('text-center');
                });
            });
        };

        // Apply on non-datatable/static tables as well.
        $('table').each(function () {
            centerStatusActionColumns(this);
        });

        window.initAdminDataTable = function (selector, options = {}) {
            const hasButtons = Array.isArray(options.buttons) && options.buttons.length > 0;
            const baseDom = "<'row mb-3 align-items-center'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
                "rt" +
                "<'row mt-3 align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";

            const userDrawCallback = options.drawCallback;

            const defaults = {
                processing: true,
                serverSide: true,
                iDisplayLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                dom: hasButtons ? baseDom : "rt<'row mt-3 align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                language: {
                    search: "",
                    searchPlaceholder: "Search...",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                },
                drawCallback: function () {
                    centerStatusActionColumns(this.api().table().node());
                    if (typeof userDrawCallback === 'function') {
                        userDrawCallback.apply(this, arguments);
                    }
                }
            };

            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }

            return $(selector).DataTable($.extend(true, {}, defaults, options));
        };
    });
</script>

@include('admin.partials.datatables_buttons_cdn')
@yield('scripts')
@stack('scripts')
@include('components.cropper')
@include('common_script.address-script')

@can('View Backups')
    <form method="POST" action="{{ route('admin.backup.download') }}" id="backup-download-form" class="d-none">
        @csrf
    </form>
    <div id="backup-loading-overlay" class="position-fixed top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center bg-dark bg-opacity-50" style="z-index: 9999;">
        <div class="text-center p-4">
            <div class="spinner-border text-light mb-3" role="status" aria-label="Backup in progress"></div>
            <h5 class="text-white mb-2">Backing up...</h5>
            <p class="text-white mb-1">This may take a few minutes. Please wait until the backup is complete.</p>
            <p class="text-white mb-0">Do not refresh the page until the backup is complete.</p>
        </div>
    </div>
    <script>
        (function () {
            const trigger = document.getElementById('backup-download-trigger');
            const form = document.getElementById('backup-download-form');
            const overlay = document.getElementById('backup-loading-overlay');
            if (!trigger || !form || !overlay) return;

            let backupInProgress = false;

            function getFilename(disposition, fallback) {
                if (!disposition) return fallback;
                const utfMatch = disposition.match(/filename\*=UTF-8''([^;]+)/i);
                if (utfMatch && utfMatch[1]) return decodeURIComponent(utfMatch[1]);
                const plainMatch = disposition.match(/filename=\"?([^\";]+)\"?/i);
                if (plainMatch && plainMatch[1]) return plainMatch[1];
                return fallback;
            }

            function showError(message) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Backup failed', text: message, confirmButtonText: 'OK' });
                    return;
                }
                alert(message);
            }

            trigger.addEventListener('click', async function (event) {
                event.preventDefault();
                if (backupInProgress) return;
                backupInProgress = true;
                overlay.classList.remove('d-none');
                overlay.classList.add('d-flex');

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/zip, application/octet-stream, application/json'
                        },
                        credentials: 'same-origin'
                    });

                    const contentType = (response.headers.get('Content-Type') || '').toLowerCase();
                    if (!response.ok) {
                        let message = 'Backup failed. Please try again.';
                        if (contentType.includes('application/json')) {
                            const data = await response.json();
                            message = data.message || message;
                        }
                        throw new Error(message);
                    }
                    if (contentType.includes('application/json') || contentType.includes('text/html')) {
                        throw new Error('Backup failed. Please try again.');
                    }

                    const blob = await response.blob();
                    if (!blob || blob.size === 0) throw new Error('Backup file was empty.');

                    const filename = getFilename(response.headers.get('Content-Disposition'), 'backup.zip');
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(url);
                } catch (error) {
                    showError(error && error.message ? error.message : 'Backup failed. Please try again.');
                } finally {
                    backupInProgress = false;
                    overlay.classList.add('d-none');
                    overlay.classList.remove('d-flex');
                }
            });
        })();
    </script>
@endcan
</body>
</html>
