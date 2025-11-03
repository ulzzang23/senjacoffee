@extends('admin.layouts.app')

@section('title', 'Add New Coffee Item')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Add New Coffee Item</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.coffee.index') }}">Coffee Menu</a></li>
          <li class="breadcrumb-item active">Add New Item</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-plus mr-1"></i>
              Coffee Item Details
            </h3>
          </div>
          <form action="{{ route('admin.coffee.store') }}" method="POST">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label for="name">Coffee Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Enter the name of the coffee item.</small>
              </div>

              <div class="form-group">
                <label for="description">Description *</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Provide a detailed description of the coffee item.</small>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="price">Price (Rp) *</label>
                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                           id="price" name="price" value="{{ old('price') }}" min="0" step="1000" required>
                    @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Enter price in Indonesian Rupiah.</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="category">Category *</label>
                    <select class="form-control @error('category') is-invalid @enderror" 
                            id="category" name="category" required>
                      <option value="">Select Category</option>
                      <option value="Hot Coffee" {{ old('category') == 'Hot Coffee' ? 'selected' : '' }}>Hot Coffee</option>
                      <option value="Cold Coffee" {{ old('category') == 'Cold Coffee' ? 'selected' : '' }}>Cold Coffee</option>
                      <option value="Specialty" {{ old('category') == 'Specialty' ? 'selected' : '' }}>Specialty</option>
                      <option value="Non-Coffee" {{ old('category') == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
                    </select>
                    @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="image">Image URL *</label>
                <input type="url" class="form-control @error('image') is-invalid @enderror" 
                       id="image" name="image" value="{{ old('image') }}" required>
                @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Enter a valid URL for the coffee item image.</small>
              </div>

              <div class="form-group">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="featured" name="featured" 
                         {{ old('featured') ? 'checked' : '' }}>
                  <label class="form-check-label" for="featured">
                    Featured Item
                  </label>
                  <small class="form-text text-muted">Check this to feature this item on the homepage.</small>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i>
                Add Coffee Item
              </button>
              <a href="{{ route('admin.coffee.index') }}" class="btn btn-secondary">
                <i class="fas fa-times mr-1"></i>
                Cancel
              </a>
            </div>
          </form>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-info-circle mr-1"></i>
              Guidelines
            </h3>
          </div>
          <div class="card-body">
            <h6>Image Requirements:</h6>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success mr-2"></i>Use high-quality images</li>
              <li><i class="fas fa-check text-success mr-2"></i>Recommended size: 500x500px</li>
              <li><i class="fas fa-check text-success mr-2"></i>Format: JPG, PNG, or WebP</li>
            </ul>

            <h6>Pricing Tips:</h6>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success mr-2"></i>Research competitor prices</li>
              <li><i class="fas fa-check text-success mr-2"></i>Consider ingredient costs</li>
              <li><i class="fas fa-check text-success mr-2"></i>Use round numbers (e.g., 25000)</li>
            </ul>

            <h6>Description Best Practices:</h6>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success mr-2"></i>Highlight unique features</li>
              <li><i class="fas fa-check text-success mr-2"></i>Mention taste profile</li>
              <li><i class="fas fa-check text-success mr-2"></i>Keep it concise but descriptive</li>
            </ul>
          </div>
        </div>

        <div class="card card-warning">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-eye mr-1"></i>
              Image Preview
            </h3>
          </div>
          <div class="card-body text-center">
            <img id="imagePreview" src="https://via.placeholder.com/200x200?text=No+Image" 
                 alt="Image Preview" class="img-fluid rounded" style="max-height: 200px;">
            <p class="text-muted mt-2">Enter an image URL to see preview</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
  // Image preview functionality
  $('#image').on('input', function() {
    const imageUrl = $(this).val();
    if (imageUrl) {
      $('#imagePreview').attr('src', imageUrl);
    } else {
      $('#imagePreview').attr('src', 'https://via.placeholder.com/200x200?text=No+Image');
    }
  });

  // Form validation
  $('form').on('submit', function(e) {
    let isValid = true;
    
    // Check required fields
    $('input[required], textarea[required], select[required]').each(function() {
      if ($(this).val().trim() === '') {
        isValid = false;
        $(this).addClass('is-invalid');
      } else {
        $(this).removeClass('is-invalid');
      }
    });

    // Validate price
    const price = $('#price').val();
    if (price && (isNaN(price) || parseFloat(price) < 0)) {
      isValid = false;
      $('#price').addClass('is-invalid');
    }

    // Validate image URL
    const imageUrl = $('#image').val();
    if (imageUrl && !isValidUrl(imageUrl)) {
      isValid = false;
      $('#image').addClass('is-invalid');
    }
    
    if (!isValid) {
      e.preventDefault();
      alert('Please fill in all required fields correctly.');
    }
  });

  function isValidUrl(string) {
    try {
      new URL(string);
      return true;
    } catch (_) {
      return false;
    }
  }
});
</script>
@endsection