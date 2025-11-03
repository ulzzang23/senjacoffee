@extends('admin.layouts.app')

@section('title', 'Services Management')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Menu Management</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Menu</li>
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
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">All Menu</h3>
                        <div class="card-tools">
                            <div class="btn-group mr-2">
                                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download"></i> Export
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.export.services.excel') }}">
                                        <i class="fas fa-file-excel text-success"></i> Export to Excel
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.export.services.pdf') }}">
                                        <i class="fas fa-file-pdf text-danger"></i> Export to PDF
                                    </a>
                                </div>
                            </div>
                            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New Menu
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($services->count() > 0)
                            <!-- Search Bar -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-search"></i>
                                            </span>
                                        </div>
                                        <input type="text" id="searchInput" class="form-control" 
                                               placeholder="Search Menu by Name, Description, or Price..." 
                                               autocomplete="off">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-right">
                                        <small class="text-muted">
                                            <span id="searchResults">{{ $services->count() }}</span> Menu Found
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="example1">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th style="width: 200px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($services as $service)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <img src="{{ $service->gambar }}" alt="{{ $service->nama }}" 
                                                         class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                </td>
                                                <td>{{ $service->nama }}</td>
                                                <td>{{ Str::limit($service->deskripsi, 50) }}</td>
                                                <td>Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.services.edit', $service) }}" 
                                                       class="btn btn-info btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.services.destroy', $service) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Are you sure you want to delete this service?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="text-muted">No services found.</p>
                                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Service
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const clearButton = document.getElementById('clearSearch');
    const searchResults = document.getElementById('searchResults');
    const tableBody = document.querySelector('#example1 tbody');
    const allRows = Array.from(tableBody.querySelectorAll('tr'));
    
    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;
        
        allRows.forEach(row => {
            const name = row.cells[2].textContent.toLowerCase();
            const description = row.cells[3].textContent.toLowerCase();
            const price = row.cells[4].textContent.toLowerCase();
            
            const matches = name.includes(searchTerm) || 
                          description.includes(searchTerm) || 
                          price.includes(searchTerm);
            
            if (matches) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update results counter
        searchResults.textContent = visibleCount;
        
        // Show/hide clear button
        clearButton.style.display = searchTerm ? 'block' : 'none';
        
        // Show no results message if needed
        showNoResultsMessage(visibleCount === 0 && searchTerm);
    }
    
    // Show/hide no results message
    function showNoResultsMessage(show) {
        let noResultsRow = document.getElementById('noResultsRow');
        
        if (show && !noResultsRow) {
            noResultsRow = document.createElement('tr');
            noResultsRow.id = 'noResultsRow';
            noResultsRow.innerHTML = `
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-search fa-2x mb-2"></i>
                    <p class="mb-0">No services found matching your search criteria</p>
                </td>
            `;
            tableBody.appendChild(noResultsRow);
        } else if (!show && noResultsRow) {
            noResultsRow.remove();
        }
    }
    
    // Event listeners
    searchInput.addEventListener('input', performSearch);
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape') {
            clearSearch();
        }
    });
    
    clearButton.addEventListener('click', clearSearch);
    
    function clearSearch() {
        searchInput.value = '';
        performSearch();
        searchInput.focus();
    }
    
    // Focus search input with Ctrl+F
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            searchInput.focus();
        }
    });
    
    // Add smooth animations
    const style = document.createElement('style');
    style.textContent = `
        #searchInput {
            transition: all 0.3s ease;
        }
        #searchInput:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            border-color: #80bdff;
        }
        .table tbody tr {
            transition: opacity 0.2s ease;
        }
        #clearSearch {
            transition: opacity 0.2s ease;
        }
    `;
    document.head.appendChild(style);
});
</script>
@endsection

@endsection
