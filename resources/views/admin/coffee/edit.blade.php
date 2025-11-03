@extends('admin.layouts.app')

@section('title', 'Edit Coffee Item')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Edit Coffee Item</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.coffee.index') }}">Coffee Menu</a></li>
          <li class="breadcrumb-item active">Edit Item</li>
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
              <i class="fas fa-edit mr-1"></i>
              Edit Coffee Item Details
            </h3>
          </div>
          <form action="{{ route('admin.coffee.update', $id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
              <div class="form-group">
                <label for="name">Coffee Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $item['name']) }}" required>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Enter the name of the coffee item.</small>
              </div>

              <div class="form-group">
                <label for="description">Description *</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="4" required>{{ old('description', $item['description']) }}</textarea>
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
                           id="price" name="price" value="{{ old('price', $item['price']) }}" min="0" step="1000" required>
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
                      <option value="Hot Coffee" {{ old('category', $item['category']) == 'Hot Coffee' ? 'selected' : '' }}>Hot Coffee</option>
                      <option value="Cold Coffee" {{ old('category', $item['category']) == 'Cold Coffee' ? 'selected' : '' }}>Cold Coffee</option>
                      <option value="Specialty" {{ old('category', $item['category']) == 'Specialty' ? 'selected' : '' }}>Specialty</option>
                      <option value="Non-Coffee" {{ old('category', $item['category']) == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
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
                       id="image" name="image" value="{{ old('image', $item['image']) }}" required>
                @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Enter a valid URL for the coffee item image.</small>
              </div>

              <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" id="status" name="status">
                  <option value="active" {{ old('status', $item['status']) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="inactive" {{ old('status', $item['status']) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <small class="form-text text-muted">Set the availability status of this item.</small>
              </div>

              <div class="form-group">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="featured" name="featured" 
                         {{ old('featured', isset($item['featured']) && $item['featured']) ? 'checked' : '' }}>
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
                Update Coffee Item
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
              Item Information
            </h3>
          </div>
          <div class="card-body">
            <dl class="row">
              <dt class="col-sm-4">ID:</dt>
              <dd class="col-sm-8">{{ $item['id'] }}</dd>
              
              <dt class="col-sm-4">Current Status:</dt>
              <dd class="col-sm-8">
                <span class="badge badge-{{ $item['status'] == 'active' ? 'success' : 'secondary' }}">
                  {{ ucfirst($item['status']) }}
                </span>
              </dd>
              
              <dt class="col-sm-4">Category:</dt>
              <dd class="col-sm-8">{{ $item['category'] }}</dd>
              
              <dt class="col-sm-4">Current Price:</dt>
              <dd class="col-sm-8">Rp {{ number_format($item['price'], 0, ',', '.') }}</dd>
            </dl>
          </div>
        </div>

        <div class="card card-warning">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-eye mr-1"></i>
              Current Image
            </h3>
          </div>
          <div class="card-body text-center">
            <img id="currentImage" src="{{ $item['image'] }}" 
                 alt="{{ $item['name'] }}" class="img-fluid rounded" style="max-height: 200px;">
          </div>
        </div>

        <div class="card card-secondary">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-eye mr-1"></i>
              Image Preview
            </h3>
          </div>
          <div class="card-body text-center">
            <img id="imagePreview" src="{{ $item['image'] }}" 
                 alt="Image Preview" class="img-fluid rounded" style="max-height: 200px;">
            <p class="text-muted mt-2">Preview of new image URL</p>
          </div>
        </div>

        <div class="card card-danger">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-trash mr-1"></i>
              Danger Zone
            </h3>
          </div>
          <div class="card-body">
            <p class="text-muted">Permanently delete this coffee item. This action cannot be undone.</p>
            <button type="button" class="btn btn-danger btn-block" onclick="deleteItem({{ $item['id'] }})">
              <i class="fas fa-trash mr-1"></i>
              Delete Item
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete "{{ $item['name'] }}"? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <form id="deleteForm" method="POST" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>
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
      $('#imagePreview').attr('src', '{{ $item['image'] }}');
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

function deleteItem(id) {
  $('#deleteForm').attr('action', '/admin/coffee-menu/' + id);
  $('#deleteModal').modal('show');
}
</script>
@endsection