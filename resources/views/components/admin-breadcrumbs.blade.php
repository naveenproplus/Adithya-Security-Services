@props(['title' => 'Dashboard', 'parent' => null, 'parentRoute' => null])

@if(strtolower((string) $title) !== 'dashboard')
    <div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="ri-home-line"></i></a></li>
                    @if($parent && $parentRoute)
                        <li class="breadcrumb-item"><a href="{{ $parentRoute }}">{{ $parent }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endif
