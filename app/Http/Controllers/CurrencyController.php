<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
        $currency = Currency::first();
        $countries = Country::get()->all();
        return view('admin.currencies.index',[
            'countries' => $countries,
            'currency' => $currency
        ]);
    }

    public function update(Request $request)
    {
        $currency = Currency::first();
        $this->validate($request, [
            'country_id' => 'required'
        ]);

        $data = $request->all();

        if($currency){
            $currency->update($data);
        }else{
            Currency::create($data);
        }
        return redirect()->back()->with('success', 'Currency Updated Successfully');
    }
}
