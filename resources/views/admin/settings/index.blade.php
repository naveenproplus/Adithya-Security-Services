@extends('admin.layout')
@section('title', 'Settings')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Settings" />
@endsection

@section('content')
<div class="container-fluid">
<div class="">
    <div class="card custom-card">
        <div class="card-header justify-content-between align-items-center">
            <h3 class="card-title">Application Settings</h3>
        </div>
        <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- General Settings -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">General Information</h6>
                            </div>

                            <!-- App Address -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control @error('app_address') is-invalid @enderror" 
                                          name="app_address" rows="3">{{ old('app_address', $settings['app_address'] ?? '') }}</textarea>
                                @error('app_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3 mt-3">Contact Information</h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control @error('app_email') is-invalid @enderror" 
                                       name="app_email" value="{{ old('app_email', $settings['app_email'] ?? '') }}">
                                @error('app_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control @error('app_mobile') is-invalid @enderror" 
                                       name="app_mobile" value="{{ old('app_mobile', $settings['app_mobile'] ?? '') }}">
                                @error('app_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">WhatsApp</label>
                                <input type="text" class="form-control @error('app_whatsapp') is-invalid @enderror" 
                                       name="app_whatsapp" value="{{ old('app_whatsapp', $settings['app_whatsapp'] ?? '') }}">
                                @error('app_whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Social Media Links -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3 mt-3">Social Media Links</h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Facebook URL</label>
                                <input type="url" class="form-control @error('app_facebook') is-invalid @enderror" 
                                       name="app_facebook" value="{{ old('app_facebook', $settings['app_facebook'] ?? '') }}" 
                                       placeholder="https://facebook.com/yourpage">
                                @error('app_facebook')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Instagram URL</label>
                                <input type="url" class="form-control @error('app_instagram') is-invalid @enderror" 
                                       name="app_instagram" value="{{ old('app_instagram', $settings['app_instagram'] ?? '') }}" 
                                       placeholder="https://instagram.com/yourprofile">
                                @error('app_instagram')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Twitter URL</label>
                                <input type="url" class="form-control @error('app_twitter') is-invalid @enderror" 
                                       name="app_twitter" value="{{ old('app_twitter', $settings['app_twitter'] ?? '') }}" 
                                       placeholder="https://twitter.com/yourhandle">
                                @error('app_twitter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">LinkedIn URL</label>
                                <input type="url" class="form-control @error('app_linkedin') is-invalid @enderror" 
                                       name="app_linkedin" value="{{ old('app_linkedin', $settings['app_linkedin'] ?? '') }}" 
                                       placeholder="https://linkedin.com/company/yourcompany">
                                @error('app_linkedin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Backup Settings -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3 mt-3">Backup</h6>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="is_backup" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="is_backup" value="1"
                                           id="is_backup" {{ old('is_backup', $settings['is_backup'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_backup">Enable backup download</label>
                                </div>
                                <small class="text-muted">When enabled, this flag can be used to control backup availability. Backup is shown in the sidebar for users with View Backups permission.</small>
                            </div>
                        </div>

                        @can('Edit Settings')
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary btn-wave">
                                <i class="ri-save-line me-1"></i> Save Settings
                            </button>
                        </div>
                        @endcan
                    </form>
        </div>
    </div>
</div>
</div>
@endsection
