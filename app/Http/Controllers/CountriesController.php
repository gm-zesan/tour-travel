<?php

namespace App\Http\Controllers;
use App\Models\Country;
use Illuminate\Http\Request;
use DataTables;

class CountriesController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:country-list', ['only' => ['index']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $countries = Country::get()->all();
            return DataTables::of($countries)
                ->addIndexColumn()
                ->make(true);
        }
        return view('admin.countries.index');
    }
}
