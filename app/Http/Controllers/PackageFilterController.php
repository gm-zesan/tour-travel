<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Http\Request;
use App\Enums\Month;
use Illuminate\Support\Facades\DB;

class PackageFilterController extends Controller
{

    public function packageFiltering()
    {
        $packagesWithoutServices = Package::where('status', 1)->latest()->paginate(6);
        $package_categories = PackageCategory::withCount('packages')->get();
        $package_durations = Package::selectRaw('MIN(id) as id, duration')->whereNotNull('duration')->groupBy('duration')->get();

        $packageCountsFormatted = $this->getPackageCountsByDate();
        $monthNames = $this->getMonthNames();

        $totalPackages = Package::count();
        $packages = $this->getAllServices($packagesWithoutServices);

        return view('frontend.hajj-umrah.package-filtering', ['packages' => $packages, 'package_categories' => $package_categories, 'totalPackages' => $totalPackages, 'package_durations' => $package_durations, 'months' => $packageCountsFormatted, 'monthNames' => $monthNames]);
    }


    
    


    public function packageAdvancedFiltering(Request $request){
        $query = $this->filterPackages($request, Package::query());
        $categoryId = $request->input('category');
        $packagesWithoutServices = $query->where('status', 1)->latest()->paginate(6);
        $packageCountsFormatted = $this->getPackageCountsByDate($categoryId);
        $monthNames = $this->getMonthNames();
        $totalPackages = Package::count();
        $package_categories = PackageCategory::withCount('packages')->get();
        $package_durations = Package::selectRaw('MIN(id) as id, duration')->whereNotNull('duration')->groupBy('duration')->get();
        $packages = $this->getAllServices($packagesWithoutServices);
        $data = [
            'packages' => $packages,
            'package_categories' => $package_categories,
            'totalPackages' => $totalPackages,
            'package_durations' => $package_durations,
            'months' => $packageCountsFormatted,
            'monthNames' => $monthNames,
        ];


        if ($request->ajax()) {
            return view('frontend.hajj-umrah.partial-packages', $data)->render();
        }
        return view('frontend.hajj-umrah.package-filtering', $data);
    }



    private function filterPackages(Request $request, $query)
    {
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }
        if ($request->has('duration') && !empty($request->duration)) {
            $query->where(function ($q) use ($request) {
                foreach ($request->duration as $duration) {
                    $q->orWhere('duration', $duration);
                }
            });
        }
        if ($request->has('month') && !empty($request->month)) {
            $monthNumber = (int) $request->month;
            if ($monthNumber >= 1 && $monthNumber <= 12) {
                $monthString = sprintf('%02d', $monthNumber);
                $month = Month::from($monthString);
                $query->whereMonth('start_date', $month->value);
            }
        }
        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        }
        return $query;
    }


    private function getPackageCountsByDate($categoryId = null)
    {
        $packageQuery = Package::whereNotNull('start_date')->where('status', 1);
        if ($categoryId) {
            $packageQuery->where('category_id', $categoryId);
        }
        $packageCounts = $packageQuery->select(DB::raw('MONTH(start_date) as month'), DB::raw('COUNT(*) as count'))
        ->groupBy(DB::raw('MONTH(start_date)'))
        ->pluck('count', 'month');

        $packageCountsFormatted = [];
        // initial for all month show
        // foreach (Month::cases() as $month) {
        //     $packageCountsFormatted[$month->name] = 0;
        // }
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


    private function getAllServices($packages)
    {
        foreach ($packages as $package) {
            $services = [];
            if ($package->visa_service) {
                $services[] = 'Visa';
            }
            if ($package->ticket_service) {
                $services[] = 'Air-Ticket';
            }
            if ($package->hotel_service) {
                $services[] = 'Hotel';
            }
            if ($package->transport_service) {
                $services[] = 'Transport';
            }
            foreach ($package->services as $service) {
                $services[] = $service->name;
            }
            $package->services = implode(', ', $services);
            $package->currency = Currency::first()->country->currency_code;
        }
        return $packages;
    }

}
