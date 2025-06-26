<?php

namespace App\Http\Controllers;

use App\Models\Visa;
use App\Models\VisaNote;
use App\Models\VisaStatus;
use Illuminate\Http\Request;

class VisaStatusController extends Controller
{
    public function store(Request $request, $id)
    {
        
        $data = $request->all();

        $oldData = Visa::findorFail($id);  

        $oldData->update([
            'status' => $data['status'],
        ]);

        VisaStatus::create([
            'visa_id' => $id,
            'status' => $data['status'],
            'note' => $data['note'],
        ]);

        return redirect()->back()->with('success', 'Visa status added successfully');
    }


    public function edit($id)
    {
        $visa = Visa::findorFail($id);
        return view('admin.visas.set-status', ['visa' => $visa]);
    }
}
