<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\ContactInfo;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\Notice;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'blogs' => Blog::count(),
            'blog_categories' => BlogCategory::count(),
            'alumni' => Alumni::count(),
            'teachers' => Teacher::count(),
            'gallery_categories' => GalleryCategory::count(),
            'gallery_images' => GalleryImage::count(),
            'notices' => Notice::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
