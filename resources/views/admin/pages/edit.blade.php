@extends('admin.layouts.app')

@section('title', 'Edit Page - ' . ucfirst($page))

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Edit {{ ucfirst($page) }} Page</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('admin.pages') }}">Page Management</a></li>
          <li class="breadcrumb-item active">Edit {{ ucfirst($page) }}</li>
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
              Edit Page Content
            </h3>
          </div>
          <form action="{{ route('admin.pages.update', $page) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
              <div class="form-group">
                <label for="title">Page Title</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="{{ $pageData['title'] ?? '' }}" required>
                <small class="form-text text-muted">This will be displayed as the main heading on the page.</small>
              </div>

              <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" class="form-control" id="subtitle" name="subtitle" 
                       value="{{ $pageData['subtitle'] ?? '' }}">
                <small class="form-text text-muted">Optional subtitle or tagline for the page.</small>
              </div>

              <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="5" required>{{ $pageData['description'] ?? '' }}</textarea>
                <small class="form-text text-muted">Main content or description for the page.</small>
              </div>

              @if($page == 'index')
              <div class="form-group">
                <label for="hero_image">Hero Image URL</label>
                <input type="url" class="form-control" id="hero_image" name="hero_image" 
                       value="https://www.foodandwine.com/thmb/CCe2JUHfjCQ44L0YTbCu97ukUzA=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Partners-Latte-FT-BLOG0523-09569880de524fe487831d95184495cc.jpg">
                <small class="form-text text-muted">URL for the hero section background image.</small>
              </div>
              @endif

              @if($page == 'services')
              <div class="form-group">
                <label>Featured Services</label>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="americano" id="service_americano" name="services[]" checked>
                      <label class="form-check-label" for="service_americano">
                        Korean Iced Americano
                      </label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="latte" id="service_latte" name="services[]" checked>
                      <label class="form-check-label" for="service_latte">
                        Caffe Latte
                      </label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="cappuccino" id="service_cappuccino" name="services[]" checked>
                      <label class="form-check-label" for="service_cappuccino">
                        Cappuccino
                      </label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="espresso" id="service_espresso" name="services[]" checked>
                      <label class="form-check-label" for="service_espresso">
                        Espresso
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              @endif

              @if($page == 'contact')
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="contact_phone">Phone Number</label>
                    <input type="text" class="form-control" id="contact_phone" name="contact_phone" 
                           value="+62 812-8786-7137">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="contact_email">Email Address</label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email" 
                           value="info@senjacoffee.com">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label for="contact_address">Address</label>
                <textarea class="form-control" id="contact_address" name="contact_address" rows="2">Bandung, Indonesia</textarea>
              </div>
              @endif
            </div>

            <div class="card-footer">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i>
                Update Page
              </button>
              <a href="{{ route('admin.pages') }}" class="btn btn-secondary">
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
              Page Information
            </h3>
          </div>
          <div class="card-body">
            <dl class="row">
              <dt class="col-sm-4">Page:</dt>
              <dd class="col-sm-8">{{ ucfirst($page) }}</dd>
              
              <dt class="col-sm-4">File:</dt>
              <dd class="col-sm-8">{{ $page }}.blade.php</dd>
              
              <dt class="col-sm-4">Status:</dt>
              <dd class="col-sm-8"><span class="badge badge-success">Active</span></dd>
              
              <dt class="col-sm-4">Last Modified:</dt>
              <dd class="col-sm-8">{{ now()->format('M d, Y H:i') }}</dd>
            </dl>
          </div>
        </div>

        <div class="card card-warning">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-eye mr-1"></i>
              Preview
            </h3>
          </div>
          <div class="card-body">
            <p class="text-muted">Preview how this page looks on your website.</p>
            <a href="{{ route($page == 'index' ? 'home' : $page) }}" target="_blank" class="btn btn-warning btn-block">
              <i class="fas fa-external-link-alt mr-1"></i>
              View Live Page
            </a>
          </div>
        </div>

        <div class="card card-secondary">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-lightbulb mr-1"></i>
              Tips
            </h3>
          </div>
          <div class="card-body">
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success mr-2"></i>Keep titles concise and descriptive</li>
              <li><i class="fas fa-check text-success mr-2"></i>Use engaging subtitles to capture attention</li>
              <li><i class="fas fa-check text-success mr-2"></i>Write clear and compelling descriptions</li>
              <li><i class="fas fa-check text-success mr-2"></i>Preview changes before publishing</li>
            </ul>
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
  // Auto-save functionality (optional)
  let autoSaveTimer;
  
  $('input, textarea').on('input', function() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(function() {
      // You can implement auto-save functionality here
      console.log('Auto-save triggered');
    }, 2000);
  });
  
  // Form validation
  $('form').on('submit', function(e) {
    let isValid = true;
    
    $('input[required], textarea[required]').each(function() {
      if ($(this).val().trim() === '') {
        isValid = false;
        $(this).addClass('is-invalid');
      } else {
        $(this).removeClass('is-invalid');
      }
    });
    
    if (!isValid) {
      e.preventDefault();
      alert('Please fill in all required fields.');
    }
  });
});
</script>
@endsection