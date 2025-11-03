@extends('admin.layouts.app')

@section('title', 'Coffee Menu Management')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Coffee Menu Management</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Coffee Menu</li>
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
              <i class="fas fa-coffee mr-1"></i>
              Coffee Menu Items
            </h3>
            <div class="card-tools">
              <div class="btn-group mr-2">
                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="fas fa-download"></i> Export
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('admin.export.coffee.excel') }}">
                    <i class="fas fa-file-excel text-success"></i> Export to Excel
                  </a>
                  <a class="dropdown-item" href="{{ route('admin.export.coffee.pdf') }}">
                    <i class="fas fa-file-pdf text-danger"></i> Export to PDF
                  </a>
                </div>
              </div>
              <a href="{{ route('admin.coffee.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i>
                Add New Item
              </a>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($coffeeItems as $item)
                  <tr>
                    <td>
                      <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" 
                           class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                    </td>
                    <td>
                      <strong>{{ $item['name'] }}</strong>
                      <br>
                      <small class="text-muted">{{ Str::limit($item['description'], 50) }}</small>
                    </td>
                    <td>
                      <span class="badge badge-{{ $item['category'] == 'Hot Coffee' ? 'danger' : 'info' }}">
                        {{ $item['category'] }}
                      </span>
                    </td>
                    <td>
                      <strong>Rp {{ number_format($item['price'], 0, ',', '.') }}</strong>
                    </td>
                    <td>
                      <span class="badge badge-success">{{ ucfirst($item['status']) }}</span>
                    </td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="{{ route('admin.coffee.edit', $item['id']) }}" class="btn btn-primary btn-sm">
                          <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem({{ $item['id'] }})">
                          <i class="fas fa-trash"></i> Delete
                        </button>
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
            <h3>{{ count($coffeeItems) }}</h3>
            <p>Total Items</p>
          </div>
          <div class="icon">
            <i class="fas fa-coffee"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ count(array_filter($coffeeItems, function($item) { return $item['status'] == 'active'; })) }}</h3>
            <p>Active Items</p>
          </div>
          <div class="icon">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Hot Coffee'; })) }}</h3>
            <p>Hot Coffee</p>
          </div>
          <div class="icon">
            <i class="fas fa-fire"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Cold Coffee'; })) }}</h3>
            <p>Cold Coffee</p>
          </div>
          <div class="icon">
            <i class="fas fa-snowflake"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Cold Drink'; })) }}</h3>
            <p>Cold Drink</p>
          </div>
          <div class="icon">
            <i class="fas fa-snowflake"></i>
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
        Are you sure you want to delete this coffee item? This action cannot be undone.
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
function deleteItem(id) {
  $('#deleteForm').attr('action', '/admin/coffee-menu/' + id);
  $('#deleteModal').modal('show');
}
</script>
@endsection