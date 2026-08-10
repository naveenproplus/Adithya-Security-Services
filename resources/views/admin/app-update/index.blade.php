@extends('admin.layout')
@section('title', 'App Update')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="App Update" />
@endsection

@section('content')
<div class="container-fluid">
<div class="">
    <div class="card custom-card">
        <div class="card-header justify-content-between align-items-center">
            <h3 class="card-title">App Update</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.app-update.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <div class="d-flex justify-content-start align-items-center">
                        <div class="text-start">
                            <div id="image-dropzone" class="image-box border border-dashed rounded d-flex align-items-center justify-content-center flex-column text-center bg-light p-3" style="width: 320px; max-width: 100%; height: 180px; cursor: pointer;">
                                <i class="ri-upload-cloud-2-line fs-24 text-muted"></i>
                                <p class="text-muted mb-0 fs-12">Drag and drop a file here or click</p>
                                <img id="image-preview" src="" class="img-fluid d-none" alt="" style="max-height: 160px; object-fit: contain;">
                            </div>
                            <input type="file" id="image-input" name="image" class="d-none" accept="image/*">
                        </div>
                    </div>
                    @error('image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $item->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Current Version</label>
                        <input type="text" class="form-control" value="{{ $item->version }}" disabled readonly>
                    </div>
                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                        <label class="form-label">New Version <span class="text-danger">*</span></label>
                        <input type="text" name="new_version" class="form-control @error('new_version') is-invalid @enderror"
                               value="{{ old('new_version') }}" required placeholder="e.g. 1.0.7">
                        @error('new_version')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Android Link</label>
                        <input type="text" name="android_link" class="form-control @error('android_link') is-invalid @enderror"
                               value="{{ old('android_link', $item->android_link) }}" placeholder="market://details?id=...">
                        @error('android_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                        <label class="form-label">IOS Link</label>
                        <input type="text" name="ios_link" class="form-control @error('ios_link') is-invalid @enderror"
                               value="{{ old('ios_link', $item->ios_link) }}" placeholder="https://apps.apple.com/...">
                        @error('ios_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Submit Text <span class="text-danger">*</span></label>
                        <input type="text" name="submit_text" class="form-control @error('submit_text') is-invalid @enderror"
                               value="{{ old('submit_text', $item->submit_text) }}" required>
                        @error('submit_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                        <label class="form-label">Ignore Text <span class="text-danger">*</span></label>
                        <input type="text" name="ignore_text" class="form-control @error('ignore_text') is-invalid @enderror"
                               value="{{ old('ignore_text', $item->ignore_text) }}" required>
                        @error('ignore_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Force Update <span class="text-danger">*</span></label>
                        <select name="force_update" class="form-control @error('force_update') is-invalid @enderror" required>
                            <option value="1" {{ (string) old('force_update', $item->force_update ? '1' : '0') === '1' ? 'selected' : '' }}>Enable</option>
                            <option value="0" {{ (string) old('force_update', $item->force_update ? '1' : '0') === '0' ? 'selected' : '' }}>Disable</option>
                        </select>
                        @error('force_update')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                        <label class="form-label">Update To <span class="text-danger">*</span></label>
                        <select name="update_to" class="form-control @error('update_to') is-invalid @enderror" required>
                            <option value="android" {{ old('update_to', $item->update_to) === 'android' ? 'selected' : '' }}>Android Only</option>
                            <option value="ios" {{ old('update_to', $item->update_to) === 'ios' ? 'selected' : '' }}>IOS Only</option>
                            <option value="both" {{ old('update_to', $item->update_to) === 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                        @error('update_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @can('Edit App Update')
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary btn-wave">
                        <i class="ri-save-line me-1"></i> Save
                    </button>
                </div>
                @endcan
            </form>
        </div>
    </div>
</div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        @if($item->image)
            $("#image-preview").removeClass("d-none").attr("src", "{{ Storage::url($item->image) }}");
            $("#image-dropzone i, #image-dropzone p").hide();
        @endif
    });
</script>
@endsection
