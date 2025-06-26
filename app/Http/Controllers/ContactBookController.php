<?php

namespace App\Http\Controllers;

use App\Models\ContactBook;
use Illuminate\Http\Request;
use DataTables;
class ContactBookController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()) {
            $contact_book = ContactBook::get()->all();
            return DataTables::of($contact_book)
                ->addIndexColumn()
                ->addColumn('name', function($row){
                    return $row->first_name . ' ' . $row->last_name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.contact-book.index');
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        return view('admin.contact-book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'email' => 'email | unique:contact_books,email',
            'phone_no' => 'unique:contact_books,phone_no',
            'nid' => 'unique:contact_books,nid',
        ],[
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.unique' => 'Phone number is already taken',
            'nid.unique' => 'NID is already taken',
        ]);
        $data = $request->all();

        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
        }

        ContactBook::create($data);
        
        return redirect()->route('contact-book')->with('success','Contact Book created successfully');
    }



    /**
     * Show the form for editing the specified resource.
    */
    public function edit($id)
    {
        $contact_book = ContactBook::findOrFail($id);
        return view('admin.contact-book.edit',[
            'contact_book' => $contact_book
        ]);
    }

    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, $id)
    {
        $contact_book = ContactBook::findOrFail($id);

        $this->validate($request, [
            'email' => 'required|email|unique:contact_books,email,' . $contact_book->id,
            'phone_no' => 'required|unique:contact_books,phone_no,' . $contact_book->id,
            'nid' => 'required|numeric|unique:contact_books,nid,' . $contact_book->id,
        ], [
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.unique' => 'Phone number is already taken',
            'nid.unique' => 'NID is already taken',
        ]);

        $data = $request->all();

        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            dd($image);
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;

            if($contact_book->image != ""){
                if(file_exists($contact_book->image)){
                    unlink($contact_book->image);
                }
            }
        }

        $contact_book->update($data);

        return redirect()->route('contact-book')->with('success','Contact Book updated successfully');
    }

    public function delete($id)
    {
        $contact_book = ContactBook::findOrFail($id);
        $contact_book->delete();
        return redirect()->route('contact-book')->with('success','Contact Book deleted successfully');
    }
}
