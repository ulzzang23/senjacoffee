@extends('admin.layouts.app')

@section('title', 'FAQ Management')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">FAQ Management</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">FAQ</li>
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
                        <h3 class="card-title">All FAQs</h3>
                        <div class="card-tools">
                            <div class="btn-group mr-2">
                                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download"></i> Export
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.export.faq.excel') }}">
                                        <i class="fas fa-file-excel text-success"></i> Export to Excel
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.export.faq.pdf') }}">
                                        <i class="fas fa-file-pdf text-danger"></i> Export to PDF
                                    </a>
                                </div>
                            </div>
                            <a href="{{ route('admin.faq.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New FAQ
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($faqs->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Question</th>
                                            <th>Answer</th>
                                            <th style="width: 200px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($faqs as $faq)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $faq->tanya }}</td>
                                                <td>{{ Str::limit($faq->jawab, 100) }}</td>
                                                <td>
                                                    <a href="{{ route('admin.faq.edit', $faq) }}" 
                                                       class="btn btn-info btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.faq.destroy', $faq) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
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
                                <p class="text-muted">No FAQs found.</p>
                                <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First FAQ
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
