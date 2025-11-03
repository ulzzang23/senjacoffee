@extends('admin.layouts.app')

@section('title', 'Edit Service')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-loading.css') }}">
@endsection

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Service</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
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
                        <h3 class="card-title">Edit Service: {{ $service->nama }}</h3>
                    </div>
                    <form action="{{ route('admin.services.update', $service) }}" method="POST" data-custom-validation="true">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="nama">Service Name</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama', $service->nama) }}"
                                       placeholder="Enter service name" required>
                                @error('nama')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Description</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                          id="deskripsi" name="deskripsi" rows="4"
                                          placeholder="Enter service description" required>{{ old('deskripsi', $service->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gambar">Image URL</label>
                                <input type="url" class="form-control @error('gambar') is-invalid @enderror" 
                                       id="gambar" name="gambar" value="{{ old('gambar', $service->gambar) }}"
                                       placeholder="https://example.com/image.jpg" required>
                                @error('gambar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Enter a valid image URL</small>
                                @if($service->gambar)
                                    <div class="mt-2">
                                        <img src="{{ $service->gambar }}" alt="{{ $service->nama }}" 
                                             class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="harga">Price (Rp)</label>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                       id="harga" name="harga" value="{{ old('harga', $service->harga) }}"
                                       placeholder="25000" min="0" step="1000" required>
                                @error('harga')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Enter price in Indonesian Rupiah</small>
                            </div>
                        </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="btn-text">
                                    <i class="fas fa-save"></i> Update Service
                                </span>
                            </button>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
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
    // Enhanced form validation and loading
    const form = document.querySelector('form');
    const imageInput = document.getElementById('gambar');
    const priceInput = document.getElementById('harga');
    
    // Format price input with thousand separators
    priceInput.addEventListener('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            // Format with thousand separators for display
            let formatted = parseInt(value).toLocaleString('id-ID');
            this.setAttribute('data-raw-value', value);
        }
    });
    
    // Handle form submission with custom messages
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Set raw price value before submission
        if (priceInput.hasAttribute('data-raw-value')) {
            priceInput.value = priceInput.getAttribute('data-raw-value');
        }
        
        // Simple validation
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });
        
        if (isValid) {
            // Show loading with spinning animation
            adminFormLoader.showLoading('Updating service data...', 'default');
            adminFormLoader.startProgress();
            
            // Disable form elements
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.classList.add('btn-loading');
            
            // Submit form immediately
            form.submit();
        }
    });
    
    // Real-time image validation
    imageInput.addEventListener('blur', function() {
        const url = this.value.trim();
        if (url && adminFormLoader.isValidUrl(url)) {
            // Test if image loads
            const img = new Image();
            img.onload = () => {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                adminFormLoader.hideFieldError(this);
            };
            img.onerror = () => {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
                adminFormLoader.showFieldError(this, 'Unable to load image from this URL');
            };
            img.src = url;
        }
    });
    
    // Character count for description
    const descriptionTextarea = document.getElementById('deskripsi');
    const charCountDiv = document.createElement('div');
    charCountDiv.className = 'text-muted mt-1';
    charCountDiv.style.fontSize = '0.875em';
    descriptionTextarea.parentNode.appendChild(charCountDiv);
    
    function updateCharCount() {
        const length = descriptionTextarea.value.length;
        const maxLength = 500; // Recommended max length
        charCountDiv.textContent = `${length} characters`;
        
        if (length > maxLength) {
            charCountDiv.className = 'text-warning mt-1';
            charCountDiv.textContent = `${length} characters (recommended: ${maxLength} max)`;
        } else {
            charCountDiv.className = 'text-muted mt-1';
        }
    }
    
    descriptionTextarea.addEventListener('input', updateCharCount);
    updateCharCount(); // Initial count
});
</script>
@endsection

@endsection
