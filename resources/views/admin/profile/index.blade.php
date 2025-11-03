@extends('admin.layouts.app')

@section('title', 'Profile Management')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Profile Management</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Profile</li>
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
                        <h3 class="card-title">Company Profile Information</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($profile)
                            <div class="row">
                                <div class="col-md-4">
                                    <strong><i class="fas fa-star mr-1"></i> Favicon</strong>
                                    <p class="text-muted">
                                        @if($profile->favicon)
                                            <img src="{{ $profile->favicon }}" alt="Favicon" width="32" height="32" class="mr-2">
                                            {{ $profile->favicon }}
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </p>
                                    <hr>
                                </div>
                                <div class="col-md-8">
                                    <strong><i class="fas fa-info-circle mr-1"></i> About Information</strong>
                                    <p class="text-muted">
                                        @if($profile->about)
                                            {{ Str::limit($profile->about, 200) }}
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </p>
                                    <hr>
                                    
                                    <strong><i class="fas fa-phone mr-1"></i> Contact Information</strong>
                                    <p class="text-muted">
                                        @if($profile->contact)
                                            {{ Str::limit($profile->contact, 200) }}
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="text-center">
                                <p class="text-muted">No profile information found.</p>
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create Profile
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
