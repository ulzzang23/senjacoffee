@extends('admin.layouts.app')

@section('title', 'Page Management')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Page Management</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Page Management</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-check"></i> Success!</h5>
      {{ session('success') }}
    </div>
    @endif

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-file-alt mr-1"></i>
              Website Pages
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Page Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pages as $key => $pageName)
                  <tr>
                    <td>
                      <strong>{{ $pageName }}</strong>
                      <br>
                      <small class="text-muted">{{ ucfirst($key) }}.blade.php</small>
                    </td>
                    <td>
                      @switch($key)
                        @case('index')
                          Main landing page with hero section and features
                          @break
                        @case('about')
                          Company story and mission information
                          @break
                        @case('services')
                          Coffee menu and service offerings
                          @break
                        @case('testimonials')
                          Customer reviews and testimonials
                          @break
                        @case('contact')
                          Contact information and contact form
                          @break
                        @default
                          Page description
                      @endswitch
                    </td>
                    <td>
                      <span class="badge badge-success">Active</span>
                    </td>
                    <td>
                      <small class="text-muted">
                        <i class="fas fa-clock mr-1"></i>
                        {{ now()->subDays(rand(1, 7))->format('M d, Y') }}
                      </small>
                    </td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="{{ route('admin.pages.edit', $key) }}" class="btn btn-primary btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route($key == 'index' ? 'home' : $key) }}" target="_blank" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i> View
                        </a>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Stats -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ count($pages) }}</h3>
            <p>Total Pages</p>
          </div>
          <div class="icon">
            <i class="fas fa-file-alt"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ count($pages) }}</h3>
            <p>Active Pages</p>
          </div>
          <div class="icon">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>0</h3>
            <p>Draft Pages</p>
          </div>
          <div class="icon">
            <i class="fas fa-edit"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ now()->format('M d') }}</h3>
            <p>Last Update</p>
          </div>
          <div class="icon">
            <i class="fas fa-calendar"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection