<?php

namespace App\Http\Controllers;

use App\Models\PaymentAccount;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use DataTables;
class PaymentAccountController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            $payment_accounts = PaymentAccount::get()->all();
            return DataTables::of($payment_accounts)
                ->addIndexColumn()
                ->addColumn('payment_method_id', function($row){
                    return $row->paymentMethod->payment_method;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.payment-accounts.index');
    }

    public function create()
    {
        $paymentMethods = PaymentMethod::get()->all();
        return view('admin.payment-accounts.create', [
            'paymentMethods' => $paymentMethods,
        
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'payment_method_id' => 'required',
        ], [
            'payment_method_id.required' => 'The payment method field is required.',
        ]);

        $data = $request->all();
        PaymentAccount::create($data);

        return redirect()->route('payment_account')->with('success', 'Payment account created successfully.');
    }

    public function edit($id)
    {
        $payment_account = PaymentAccount::find($id);
        $paymentMethods = PaymentMethod::get()->all();
        return view('admin.payment-accounts.edit', [
            'payment_account' => $payment_account,
            'paymentMethods' => $paymentMethods,
        
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'payment_method_id' => 'required',
        ], [
            'payment_method_id.required' => 'The payment method field is required.',
        ]);

        $data = $request->all();
        $paymentAccount = PaymentAccount::find($id);
        $paymentAccount->update($data);

        return redirect()->route('payment_account')->with('success', 'Payment account updated successfully.');
    }

    public function delete($id)
    {
        $paymentAccount = PaymentAccount::find($id);
        $paymentAccount->delete();

        return redirect()->route('payment_account')->with('success', 'Payment account deleted successfully.');
    }

    public function getPaymentAccountByPaymentMethod(){
        $getpaymentaccounts = PaymentAccount::where('payment_method_id',$_GET['id'])->get();
        $getPaymentMethod = PaymentMethod::where('id',$_GET['id'])->first();
        return response()->json(
            [
                'payment_accounts' => $getpaymentaccounts,
                'payment_method' => $getPaymentMethod->payment_method,
            ]
        );
    }
}
