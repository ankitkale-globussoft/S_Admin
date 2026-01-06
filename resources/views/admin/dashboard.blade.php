@extends('layouts.master', ['panel' => 'admin'])
@section('title', 'Admin Dashboard')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4">Dashboard</h4>

            <div class="row">
                <!-- Blogs -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bxl-blogger"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Blogs</span>
                            <h3 class="card-title mb-2">{{ $stats['blogs'] }}</h3>
                            <small class="text-success fw-semibold">{{ $stats['blog_categories'] }} Categories</small>
                        </div>
                    </div>
                </div>

                <!-- Alumni -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-user-voice"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Alumni</span>
                            <h3 class="card-title mb-2">{{ $stats['alumni'] }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Teachers -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-info"><i class="bx bx-user"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Teachers</span>
                            <h3 class="card-title mb-2">{{ $stats['teachers'] }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Notices -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-bell"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Notices</span>
                            <h3 class="card-title mb-2">{{ $stats['notices'] }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Gallery -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-images"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Gallery Images</span>
                            <h3 class="card-title mb-2">{{ $stats['gallery_images'] }}</h3>
                            <small class="text-danger fw-semibold">{{ $stats['gallery_categories'] }} Albums</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                   <div class="card">
                       <h5 class="card-header">Welcome to Application Admin Panel</h5>
                       <div class="card-body">
                           <p>Use the sidebar to navigate to different modules and manage your website content.</p>
                       </div>
                   </div>
                </div>
            </div>

        </div>
    </div>
@endsection