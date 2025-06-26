<?php

namespace App\Http\Controllers;

use App\Enums\Month;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Category;
use App\Models\Client;
use App\Models\ClientType;
use App\Models\Company;
use App\Models\Currency;
use App\Models\OurTeam;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    const PACKAGE_CATEGORIES = [
        'HAJJ' => 'hajj',
        'UMRAH' => 'umrah',
        'VISA' => 'visa',
    ];

    public function index() {
        $blogs = Blog::wherehas('category')->with('category')->latest()->take(3)->get();
        $packages = Package::where('status', 1)->whereHas('category', function ($query) {
            $query->where('slug', self::PACKAGE_CATEGORIES['UMRAH']);
        })->latest()->take(6)->get();

        $visa_packages = Package::where('status', 1)->whereHas('category', function($query){
            $query->where('slug', self::PACKAGE_CATEGORIES['VISA']);
        })->get();
        
        foreach ($packages as $package) {
            $package->services = $this->getServices($package);
        }

        // for search package and go filtering page
        $umrah_id = PackageCategory::where('slug', self::PACKAGE_CATEGORIES['UMRAH'])->first()->id;
        $packageCountsFormatted = $this->getPackageCountsByDate($umrah_id);
        $monthNames = $this->getMonthNames();

        $currency = Currency::first()->country->currency_code;

        return view($this->viewPageReturn('index'),['blogs' => $blogs, 'packages' => $packages, 'currency' => $currency, 'visa_packages' => $visa_packages, 'umrah_id' => $umrah_id, 'months' => $packageCountsFormatted, 'monthNames' => $monthNames]);
    }

    


    public function about(){
        return view($this->viewPageReturn('about'));
    }

    public function blogList(){
        $blogs = Blog::paginate(4);
        $latestBlogs = Blog::latest()->take(3)->get();
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $totalBlogs = Blog::count();
        return view($this->viewPageReturn('blog'), ['blogs' => $blogs, 'latestBlogs' => $latestBlogs, 'blogCategories' => $blogCategories, 'totalBlogs' => $totalBlogs]);
    }

    public function categoryWiseBlog($category_id){
        $category = BlogCategory::findorfail($category_id);
        $blogs = Blog::where('category_id', $category->id)->paginate(4);
        $latestBlogs = Blog::latest()->take(3)->get();
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $totalBlogs = Blog::count();
        return view($this->viewPageReturn('blog'), ['category' => $category, 'blogs' => $blogs, 'latestBlogs' => $latestBlogs, 'blogCategories' => $blogCategories, 'totalBlogs' => $totalBlogs]);
    }

    public function blogDetails($id){
        $blog = Blog::findorfail($id);
        $latestBlogs = Blog::where('id', '!=', $id)->latest()->take(3)->get();
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $totalBlogs = Blog::count();
        $latestPackages = Package::where('status', 1)->latest()->take(3)->get();
        return view($this->viewPageReturn('blog-details'), ['blog' => $blog, 'latestBlogs' => $latestBlogs, 'blogCategories' => $blogCategories, 'totalBlogs' => $totalBlogs, 'latestPackages' => $latestPackages]);
    }
    
    public function contact(){
        return view($this->viewPageReturn('contact'));
    }

    public function ourTeam(){
        return view($this->viewPageReturn('ourTeam'), ['teams' => OurTeam::all()]);
    }

    public function faq(){
        return view($this->viewPageReturn('faq'));
    }


    public function privacy(){
        return view($this->viewPageReturn('privacy'));
    }


    public function termsofuse(){
        return view($this->viewPageReturn('termsofuse'));
    }


    public function cookie(){
        return view($this->viewPageReturn('cookie'));
    }


    public function helpcenter(){
        return view($this->viewPageReturn('helpcenter'));
    }



    // Hajj - Umrah
    public function packageDetails($id)
    {
        $package = Package::findorfail($id);
        $services = $this->getServices($package);
        $currency = Currency::first()->country->currency_code;
        $company = Company::first();
        return view($this->viewPageReturn('package-details'), ['package' => $package, 'currency' => $currency, 'company' => $company, 'services' => $services]);
    }
    



    private function viewPageReturn($page){
        $theme = Theme::where('status', 1)->first();
        $viewPage = 'frontend.' . $theme->slug . '.' . $page;
        if (!view()->exists($viewPage)) {
            return 'frontend.404';
        } else {
            return $viewPage;
        }
    }

    private function getServices($package){
        $services = [];
        if($package->visa_service){
            $services[] = 'Visa';
        }
        if ($package->ticket_service) {
            $services[] = 'Air-Ticket';
        }
        if($package->hotel_service){
            $services[] = 'Hotel';
        }
        if($package->transport_service){
            $services[] = 'Transport';
        }
        foreach($package->services as $service){
            $services[] = $service->name;
        }
        return $services;
    }

    private function getPackageCountsByDate($categoryId)
    {
        $packageQuery = Package::whereNotNull('start_date')->where('status', 1)->where('category_id', $categoryId);
        $packageCounts = $packageQuery->select(DB::raw('MONTH(start_date) as month'), DB::raw('COUNT(*) as count'))
        ->groupBy(DB::raw('MONTH(start_date)'))
        ->pluck('count', 'month');
        $packageCountsFormatted = [];
        foreach ($packageCounts as $mon => $count) {
            $monthName = Month::fromValue((string) $mon)->name;
            $packageCountsFormatted[$monthName] = $count;
        }
        return $packageCountsFormatted;
    }

    private function getMonthNames()
    {
        $monthNames = [];
        foreach (Month::cases() as $month) {
            $monthNames[$month->name] = $month->value;
        }
        return $monthNames;
    }


}
