@extends('admin.layouts.app')

@section('title', 'Edit Profile')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-loading.css') }}">
@endsection

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Profile</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.profile.index') }}">Profile</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Company Profile</h3>
                    </div>
                    <form action="{{ route('admin.profile.update') }}" method="POST" data-custom-validation="true">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="favicon">Favicon URL</label>
                                <input type="text" class="form-control @error('favicon') is-invalid @enderror" 
                                       id="favicon" name="favicon" 
                                       value="{{ old('favicon', $profile->favicon ?? '') }}"
                                       placeholder="https://example.com/favicon.ico">
                                @error('favicon')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Enter the URL for the website favicon</small>
                            </div>

                            <div class="form-group">
                                <label for="about">About Information</label>
                                <textarea class="form-control @error('about') is-invalid @enderror" 
                                          id="about" name="about" rows="8"
                                          placeholder="Enter company about information...">{{ old('about', $profile->about ?? '') }}</textarea>
                                @error('about')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">This will be displayed on the about page</small>
                            </div>

                            <div class="form-group">
                                <label for="contact">Contact Information</label>
                                <textarea class="form-control @error('contact') is-invalid @enderror" 
                                          id="contact" name="contact" rows="8"
                                          placeholder="Enter contact information...">{{ old('contact', $profile->contact ?? '') }}</textarea>
                                @error('contact')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">This will be displayed on the contact page</small>
                            </div>
                        </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="btn-text">
                                    <i class="fas fa-save"></i> Save Changes
                                </span>
                            </button>
                            <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script src="{{ asset('js/admin-loading.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const faviconInput = document.getElementById('favicon');
    const aboutTextarea = document.getElementById('about');
    const contactTextarea = document.getElementById('contact');
    
    // Handle form submission with custom messages
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading with dots animation
        adminFormLoader.showLoading('Updating company profile...', 'dots');
        adminFormLoader.startProgress();
        
        // Disable form elements
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.classList.add('btn-loading');
        
        // Submit form immediately
        form.submit();
    });
    
    // Real-time favicon validation
    faviconInput.addEventListener('blur', function() {
        const url = this.value.trim();
        if (url && adminFormLoader.isValidUrl(url)) {
            // Test if favicon loads
            const img = new Image();
            img.onload = () => {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                adminFormLoader.hideFieldError(this);
                
                // Show favicon preview
                let previewContainer = this.parentNode.querySelector('.favicon-preview');
                if (!previewContainer) {
                    previewContainer = document.createElement('div');
                    previewContainer.className = 'favicon-preview mt-2';
                    this.parentNode.appendChild(previewContainer);
                }
                previewContainer.innerHTML = `
                    <img src="${url}" alt="Favicon Preview" style="width: 32px; height: 32px;">
                    <small class="d-block text-success mt-1">
                        <i class="fas fa-check"></i> Favicon loaded successfully
                    </small>
                `;
            };
            img.onerror = () => {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                adminFormLoader.showFieldError(this, 'Unable to load favicon from this URL');
                
                // Remove preview if exists
                const previewContainer = this.parentNode.querySelector('.favicon-preview');
                if (previewContainer) {
                    previewContainer.remove();
                }
            };
            img.src = url;
        }
    });
    
    // Character count for about section
    const aboutCharCountDiv = document.createElement('div');
    aboutCharCountDiv.className = 'text-muted mt-1';
    aboutCharCountDiv.style.fontSize = '0.875em';
    aboutTextarea.parentNode.appendChild(aboutCharCountDiv);
    
    function updateAboutCharCount() {
        const length = aboutTextarea.value.length;
        const maxLength = 2000;
        aboutCharCountDiv.textContent = `${length} characters`;
        
        if (length > maxLength) {
            aboutCharCountDiv.className = 'text-warning mt-1';
            aboutCharCountDiv.textContent = `${length} characters (recommended: ${maxLength} max)`;
        } else {
            aboutCharCountDiv.className = 'text-muted mt-1';
        }
    }
    
    // Character count for contact section
    const contactCharCountDiv = document.createElement('div');
    contactCharCountDiv.className = 'text-muted mt-1';
    contactCharCountDiv.style.fontSize = '0.875em';
    contactTextarea.parentNode.appendChild(contactCharCountDiv);
    
    function updateContactCharCount() {
        const length = contactTextarea.value.length;
        const maxLength = 1500;
        contactCharCountDiv.textContent = `${length} characters`;
        
        if (length > maxLength) {
            contactCharCountDiv.className = 'text-warning mt-1';
            contactCharCountDiv.textContent = `${length} characters (recommended: ${maxLength} max)`;
        } else {
            contactCharCountDiv.className = 'text-muted mt-1';
        }
    }
    
    aboutTextarea.addEventListener('input', updateAboutCharCount);
    contactTextarea.addEventListener('input', updateContactCharCount);
    updateAboutCharCount();
    updateContactCharCount();
    
    // Auto-resize textareas
    function autoResize(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = Math.max(textarea.scrollHeight, 150) + 'px';
    }
    
    aboutTextarea.addEventListener('input', function() {
        autoResize(this);
    });
    
    contactTextarea.addEventListener('input', function() {
        autoResize(this);
    });
    
    // Initial resize
    autoResize(aboutTextarea);
    autoResize(contactTextarea);
    
    // Add helpful tooltips
    const tooltipStyle = document.createElement('style');
    tooltipStyle.textContent = `
        .form-tooltip {
            position: relative;
            display: inline-block;
            margin-left: 5px;
            color: #6c757d;
            cursor: help;
        }
        
        .form-tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .form-tooltip:hover::before {
            content: '';
            position: absolute;
            bottom: 115%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: #333;
            z-index: 1000;
        }
    `;
    document.head.appendChild(tooltipStyle);
    
    // Add tooltips to labels
    const faviconLabel = document.querySelector('label[for="favicon"]');
    faviconLabel.innerHTML += ' <i class="fas fa-info-circle form-tooltip" data-tooltip="Upload a 32x32 or 16x16 pixel icon file"></i>';
    
    const aboutLabel = document.querySelector('label[for="about"]');
    aboutLabel.innerHTML += ' <i class="fas fa-info-circle form-tooltip" data-tooltip="This content will be displayed on the About Us page"></i>';
    
    const contactLabel = document.querySelector('label[for="contact"]');
    contactLabel.innerHTML += ' <i class="fas fa-info-circle form-tooltip" data-tooltip="Include address, phone, email, and business hours"></i>';
});
</script>
@endsection

@endsection
