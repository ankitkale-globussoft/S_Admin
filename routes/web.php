<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin Routes
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    // Auth Routes
    Route::get('login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\AdminAuthController::class, 'loginSubmit']);
    // Route::get('forgot-password', function () {
    //     return 'Forgot Password Page';
    // })->name('forgot-pass');

    // Protected Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile.index');
        Route::post('profile/update', [App\Http\Controllers\Admin\ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::get('logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');

        // Blog Categories
        Route::get('blog-categories', [App\Http\Controllers\Admin\BlogCategoryController::class, 'index'])->name('blog-categories.index');
        Route::get('blog-categories/fetch', [App\Http\Controllers\Admin\BlogCategoryController::class, 'fetch'])->name('blog-categories.fetch');
        Route::get('blog-categories/fetch-all', [App\Http\Controllers\Admin\BlogCategoryController::class, 'fetchAll'])->name('blog-categories.fetch-all');
        Route::post('blog-categories', [App\Http\Controllers\Admin\BlogCategoryController::class, 'store'])->name('blog-categories.store');
        Route::get('blog-categories/{id}/edit', [App\Http\Controllers\Admin\BlogCategoryController::class, 'edit'])->name('blog-categories.edit');
        Route::put('blog-categories/{id}', [App\Http\Controllers\Admin\BlogCategoryController::class, 'update'])->name('blog-categories.update');
        Route::delete('blog-categories/{id}', [App\Http\Controllers\Admin\BlogCategoryController::class, 'destroy'])->name('blog-categories.destroy');

        // Blogs
        Route::get('blogs', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('blogs.index');
        Route::get('blogs/fetch', [App\Http\Controllers\Admin\BlogController::class, 'fetchBlogs'])->name('blogs.fetch');
        Route::get('blogs/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('blogs.create');
        Route::post('blogs', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('blogs.store');
        Route::get('blogs/{id}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('blogs.edit');
        Route::post('blogs/{id}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('blogs.update'); // Using POST for file upload update workaround if needed, or PUT
        Route::delete('blogs/{id}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('blogs.destroy');

        // Alumni
        Route::get('alumni', [App\Http\Controllers\Admin\AlumniController::class, 'index'])->name('alumni.index');
        Route::get('alumni/fetch', [App\Http\Controllers\Admin\AlumniController::class, 'fetchAlumni'])->name('alumni.fetch');
        Route::get('alumni/create', [App\Http\Controllers\Admin\AlumniController::class, 'create'])->name('alumni.create');
        Route::post('alumni', [App\Http\Controllers\Admin\AlumniController::class, 'store'])->name('alumni.store');
        Route::get('alumni/{id}/edit', [App\Http\Controllers\Admin\AlumniController::class, 'edit'])->name('alumni.edit');
        Route::post('alumni/{id}', [App\Http\Controllers\Admin\AlumniController::class, 'update'])->name('alumni.update');
        Route::delete('alumni/{id}', [App\Http\Controllers\Admin\AlumniController::class, 'destroy'])->name('alumni.destroy');

        // Teachers
        Route::get('teachers', [App\Http\Controllers\Admin\TeacherController::class, 'index'])->name('teachers.index');
        Route::get('teachers/fetch', [App\Http\Controllers\Admin\TeacherController::class, 'fetchTeachers'])->name('teachers.fetch');
        Route::get('teachers/create', [App\Http\Controllers\Admin\TeacherController::class, 'create'])->name('teachers.create');
        Route::post('teachers', [App\Http\Controllers\Admin\TeacherController::class, 'store'])->name('teachers.store');
        Route::get('teachers/{id}/edit', [App\Http\Controllers\Admin\TeacherController::class, 'edit'])->name('teachers.edit');
        Route::post('teachers/{id}', [App\Http\Controllers\Admin\TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('teachers/{id}', [App\Http\Controllers\Admin\TeacherController::class, 'destroy'])->name('teachers.destroy');

        // Gallery Categories
        Route::get('gallery-categories', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'index'])->name('gallery-categories.index');
        Route::get('gallery-categories/fetch', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'fetch'])->name('gallery-categories.fetch');
        Route::get('gallery-categories/fetch-all', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'fetchAll'])->name('gallery-categories.fetch-all');
        Route::post('gallery-categories', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'store'])->name('gallery-categories.store');
        Route::put('gallery-categories/{id}', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'update'])->name('gallery-categories.update');
        Route::delete('gallery-categories/{id}', [App\Http\Controllers\Admin\GalleryCategoryController::class, 'destroy'])->name('gallery-categories.destroy');

        // Gallery Images
        Route::get('gallery-images', [App\Http\Controllers\Admin\GalleryImageController::class, 'index'])->name('gallery-images.index');
        Route::get('gallery-images/fetch', [App\Http\Controllers\Admin\GalleryImageController::class, 'fetch'])->name('gallery-images.fetch');
        Route::get('gallery-images/create', [App\Http\Controllers\Admin\GalleryImageController::class, 'create'])->name('gallery-images.create');
        Route::post('gallery-images', [App\Http\Controllers\Admin\GalleryImageController::class, 'store'])->name('gallery-images.store');
        Route::get('gallery-images/{id}/edit', [App\Http\Controllers\Admin\GalleryImageController::class, 'edit'])->name('gallery-images.edit');
        Route::post('gallery-images/{id}', [App\Http\Controllers\Admin\GalleryImageController::class, 'update'])->name('gallery-images.update');
        Route::delete('gallery-images/{id}', [App\Http\Controllers\Admin\GalleryImageController::class, 'destroy'])->name('gallery-images.destroy');

        // Notices
        Route::get('notices', [App\Http\Controllers\Admin\NoticeController::class, 'index'])->name('notices.index');
        Route::get('notices/fetch', [App\Http\Controllers\Admin\NoticeController::class, 'fetchNotices'])->name('notices.fetch');
        Route::get('notices/create', [App\Http\Controllers\Admin\NoticeController::class, 'create'])->name('notices.create');
        Route::post('notices', [App\Http\Controllers\Admin\NoticeController::class, 'store'])->name('notices.store');
        Route::get('notices/{id}/edit', [App\Http\Controllers\Admin\NoticeController::class, 'edit'])->name('notices.edit');
        Route::post('notices/{id}', [App\Http\Controllers\Admin\NoticeController::class, 'update'])->name('notices.update');
        Route::delete('notices/{id}', [App\Http\Controllers\Admin\NoticeController::class, 'destroy'])->name('notices.destroy');

        // Contact Info
        Route::get('contact-info', [App\Http\Controllers\Admin\ContactInfoController::class, 'index'])->name('contact.index');
        Route::post('contact-info', [App\Http\Controllers\Admin\ContactInfoController::class, 'update'])->name('contact.update');

        // Carousel Slider
        Route::get('carousel', [App\Http\Controllers\Admin\CarouselController::class, 'index'])->name('carousel.index');
        Route::get('carousel/fetch', [App\Http\Controllers\Admin\CarouselController::class, 'fetch'])->name('carousel.fetch');
        Route::get('carousel/create', [App\Http\Controllers\Admin\CarouselController::class, 'create'])->name('carousel.create');
        Route::post('carousel', [App\Http\Controllers\Admin\CarouselController::class, 'store'])->name('carousel.store');
        Route::get('carousel/{id}/edit', [App\Http\Controllers\Admin\CarouselController::class, 'edit'])->name('carousel.edit');
        Route::post('carousel/{id}', [App\Http\Controllers\Admin\CarouselController::class, 'update'])->name('carousel.update');
        Route::delete('carousel/{id}', [App\Http\Controllers\Admin\CarouselController::class, 'destroy'])->name('carousel.destroy');

        // Videos
        Route::get('videos', [App\Http\Controllers\Admin\VideoController::class, 'index'])->name('videos.index');
        Route::get('videos/fetch', [App\Http\Controllers\Admin\VideoController::class, 'fetch'])->name('videos.fetch');
        Route::get('videos/create', [App\Http\Controllers\Admin\VideoController::class, 'create'])->name('videos.create');
        Route::post('videos', [App\Http\Controllers\Admin\VideoController::class, 'store'])->name('videos.store');
        Route::get('videos/{id}/edit', [App\Http\Controllers\Admin\VideoController::class, 'edit'])->name('videos.edit');
        Route::post('videos/{id}', [App\Http\Controllers\Admin\VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{id}', [App\Http\Controllers\Admin\VideoController::class, 'destroy'])->name('videos.destroy');
    });
});
