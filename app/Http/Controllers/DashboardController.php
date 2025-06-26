<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;
class DashboardController extends Controller
{
    public function index(){
        $total_category = ServiceCategory::count();
        $total_product = Service::count();
        return view('admin.home.index', [
            'total_product' => $total_product,
            'total_category' => $total_category,
        ]);
    }

    public function cacheClear(){
        Artisan::call('optimize:clear');
        return back()->with('success', 'Cache Cleared Successfully');
    }
    
    public function settings()
    {
        return view('admin.home.settings');
    }

    public function changePassword()
    {
        return view('profile.change-password');
    }
    public function myProfile()
    {
        return view('profile.my-profile');
    }

    
}
