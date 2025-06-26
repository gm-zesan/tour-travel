<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use DataTables;
class ExpenseCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:expense-category-list', ['only' => ['index']]);
        $this->middleware('permission:expense-category-create', ['only' => ['store']]);
        $this->middleware('permission:expense-category-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:expense-category-delete', ['only' => ['delete']]);
    }
    public function index(Request $request){
        $expenceCategories = ExpenseCategory::get()->all();
        if ($request->ajax()) {
            return DataTables::of($expenceCategories)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.expense-categories.index');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required | unique:expense_categories',
        ],[
            'name.required' => 'The Expense Category Name is required',
            'name.unique' => 'The Expense Category Name is already exists',
        ]);
        $data = $request->all();
        ExpenseCategory::create($data);
        return redirect()->route('expense-category')->with('success', 'Expense Category Created Successfully');
    }

    public function edit($id){
        $expense_category = ExpenseCategory::find($id);
        return view('admin.expense-categories.index', [
            'expense_category' => $expense_category,
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required | unique:expense_categories,name,'.$id,
        ],[
            'name.required' => 'The Expense Category Name is required',
            'name.unique' => 'The Expense Category Name is already exists',
        ]);
        $data = $request->all();
        $expense_category = ExpenseCategory::find($id);
        $expense_category->update($data);
        return redirect()->route('expense-category')->with('success', 'Expense Category Updated Successfully');
    }

    public function delete($id){
        $expense_category = ExpenseCategory::find($id);
        $expense_category->delete();
        return redirect()->route('expense-category')->with('success', 'Expense Category Deleted Successfully');
    }
}
