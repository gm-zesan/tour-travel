<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\PaymentAccount;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use DataTables;
class ExpenseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:expense-list', ['only' => ['index']]);
        $this->middleware('permission:expense-create', ['only' => ['create','store']]);
        $this->middleware('permission:expense-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:expense-delete', ['only' => ['delete']]);
    }
    public function index(Request $request){
        $expences = Expense::get()->all();
        if ($request->ajax()) {
            return DataTables::of($expences)
                ->addIndexColumn()
                ->addColumn('expense_category_id', function($row) {
                    return $row->expenseCategory->name;
                })
                ->addColumn('payment_method_id', function($row) {
                    return $row->paymentMethod->payment_method;
                })
                ->addColumn('payment_account_id', function($row) {
                    if($row->paymentMethod->payment_method == 'Cash'){
                        return ' N/A ';
                    }else if($row->paymentMethod->payment_method == 'Bank'){
                        return $row->paymentAccount->bank_name . ' - ' . $row->paymentAccount->account_number;
                    }else if($row->paymentMethod->payment_method == 'Mobile banking'){
                        return $row->paymentAccount->mobile_banking_type . ' - ' . $row->paymentAccount->account_number;
                    }
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.expenses.index');
    }

    public function create()
    {
        $payment_methods = PaymentMethod::get()->all();
        $payment_accounts = PaymentAccount::get()->all();
        $expense_categories = ExpenseCategory::get()->all();
        return view('admin.expenses.create', [
            'payment_methods' => $payment_methods,
            'payment_accounts' => $payment_accounts,
            'expense_categories' => $expense_categories,
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'expense_category_id' => 'required',
            'amount' => 'required',
            'payment_method_id' => 'required', 
            'note' => 'required',
        ],[
            'expense_category_id.required' => 'The Expense Category is required',
            'amount.required' => 'The Amount is required',
            'payment_method_id.required' => 'The Payment Method is required',
            'note.required' => 'The Description is required',
        ]);
        $data = $request->all();


        if($data['voucher_image_1_data'] != ""){
            $image = $request->file('voucher_image_1');
            $destinationPath = 'upload/expense/';
            $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['voucher_image_1'] = $imageValue;
        }

        if($data['voucher_image_2_data'] != ""){
            $image = $request->file('voucher_image_2');
            $destinationPath = 'upload/expense/';
            $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['voucher_image_2'] = $imageValue;
        }

        Expense::create($data);
        return redirect()->route('expense')->with('success', 'Expense Created Successfully');
    }

    public function edit($id)
    {
        $expence = Expense::find($id);
        $payment_methods = PaymentMethod::get()->all();
        $payment_accounts = PaymentAccount::where('payment_method_id', $expence->payment_method_id)->get()->all();
        $expense_categories = ExpenseCategory::get()->all();
        return view('admin.expenses.edit', [
            'payment_methods' => $payment_methods,
            'payment_accounts' => $payment_accounts,
            'expense_categories' => $expense_categories,
            'expense' => $expence,
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'expense_category_id' => 'required',
            'amount' => 'required',
            'payment_method_id' => 'required', 
            'note' => 'required',
        ],[
            'expense_category_id.required' => 'The Expense Category is required',
            'amount.required' => 'The Amount is required',
            'payment_method_id.required' => 'The Payment Method is required',
            'note.required' => 'The Description is required',
        ]);
        $data = $request->all();
        $oldData = Expense::find($id);

        if($data['voucher_image_1_data'] != ""){
            $image = $request->file('voucher_image_1');
            $destinationPath = 'upload/expense/';
            $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['voucher_image_1'] = $imageValue;

            if(file_exists($oldData->voucher_image_1)){
                unlink($oldData->voucher_image_1);
            }
        }

        if($data['voucher_image_2_data'] != ""){
            $image = $request->file('voucher_image_2');
            $destinationPath = 'upload/expense/';
            $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['voucher_image_2'] = $imageValue;

            if(file_exists($oldData->voucher_image_2)){
                unlink($oldData->voucher_image_2);
            }
        }
 
        Expense::find($id)->update($data);
        return redirect()->route('expense')->with('success', 'Expense Updated Successfully');
    }

    public function delete($id){
        $data = Expense::find($id);
        if(file_exists($data->voucher_image_1)){
            unlink($data->voucher_image_1);
        }
        if(file_exists($data->voucher_image_2)){
            unlink($data->voucher_image_2);
        }
        $data->delete();
        return redirect()->route('expense')->with('success', 'Expense Deleted Successfully');
    }
}
