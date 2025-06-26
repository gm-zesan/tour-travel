<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Client;
use App\Models\ServiceCategory;
use App\Models\ClientType;
use App\Models\Company;
use App\Models\ContactBook;
use App\Models\Passenger;
use App\Models\Service;
use Illuminate\Http\Request;
use DataTables;
class ClientController extends Controller
{

    function __construct(){
        $this->middleware('permission:client-list|client-create|client-edit|client-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:client-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:client-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:client-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $clients = Client::with('contactBook')->get()->all();
            return DataTables::of($clients)
                ->addIndexColumn()
                ->addColumn('name', function($row){
                    return $row->contactBook->first_name . ' ' . $row->contactBook->last_name;
                })
                ->addColumn('client_type_id', function($row){
                    return $row->clientType->name;
                })
                ->addColumn('phone', function($row){
                    return $row->contactBook->phone_no;
                })
                ->addColumn('email', function($row){
                    return $row->contactBook->email;
                })
                ->addColumn('nid', function($row){
                    return $row->contactBook->nid;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.clients.index');
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create()
    {
        $service_categories = ServiceCategory::get()->all();
        $agents = Agent::with('contactBook')->get()->all();
        $clientTypes = ClientType::get()->all();

        return view('admin.clients.create',[
            'service_categories' => $service_categories,
            'client_types' => $clientTypes,
            'agents' => $agents,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'client_type_id' => 'required',
            'email' => 'required | email | unique:contact_books,email',
            'phone_no' => 'required | unique:contact_books,phone_no',
        ],[
            'client_type_id.required' => 'Client type is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.required' => 'Phone number is required',
            'phone_no.unique' => 'Phone number is already taken',
        ]);
        $data = $request->all();

        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
        }

        if($data['client_type_id'] == 2){
            $this->validate($request,[
                'trade_license' => 'required | unique:clients,trade_license',
            ],[
                'trade_license.required' => 'Trade license is required',
                'trade_license.unique' => 'Trade license is already taken',
            ]);
        }

        $contactBook = ContactBook::create($data);

        Client::create([
            'agent_id' => $data['agent_id'],
            'client_type_id' => $data['client_type_id'],
            'contact_book_id' => $contactBook->id,
            'source' => $data['source'],
            'trade_license' => $data['trade_license'],
        ]);

        
        return redirect()->route('client')->with('success','Client created successfully');
    }

    public function show($id)
    {
        $client = Client::with('contactBook')->findOrFail($id);
        $clientServices = $client->services;
        $company = Company::first();
        $passengers = Passenger::get()->all();
        $client_type = $client->clientType;
        return view('admin.clients.show',[
            'client' => $client,
            'company' => $company,
            'passengers' => $passengers,
            'clientServices' => $clientServices,
            'client_type' => $client_type,
        ]);
    }


    /**
     * Show the form for editing the specified resource.
    */
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        $service_categories = ServiceCategory::get()->all();
        $client_types = ClientType::get()->all();
        $agents = Agent::with('contactBook')->get()->all();
        $clientServices = $client->services;
        return view('admin.clients.edit',[
            'client' => $client,
            'service_categories' => $service_categories,
            'client_types' => $client_types,
            'agents' => $agents,
            'clientServices' => $clientServices,
        ]);
    }

    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $this->validate($request,[
            'client_type_id' => 'required',
            'email' => 'required | email | unique:contact_books,email,'.$client->contact_book_id,
            'phone_no' => 'required | unique:contact_books,phone_no,'.$client->contact_book_id,

        ],[
            'client_type_id.required' => 'Client type is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.required' => 'Phone number is required',
            'phone_no.unique' => 'Phone number is already taken',
        ]);
        $data = $request->all();

        if($data['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;

            if($client->image != ""){
                if(file_exists($client->image)){
                    unlink($client->image);
                }
            }
        }

        if($data['client_type_id'] == 2){
            $this->validate($request,[
                'trade_license' => 'required | unique:clients,trade_license,'.$client->id,
            ],[
                'trade_license.required' => 'Trade license is required',
                'trade_license.unique' => 'Trade license is already taken',
            ]);
        }

        $client->contactBook->update($data);

        $client->update([
            'agent_id' => $data['agent_id'],
            'client_type_id' => $data['client_type_id'],
            'source' => $data['source'],
            'trade_license' => $data['trade_license'],
        ]);

        return redirect()->route('client')->with('success','Client updated successfully');
    }

    public function delete($id)
    {
        $client = Client::with('contactBook')->findOrFail($id);
        $client->delete();
        return redirect()->route('client')->with('success','Client deleted successfully');
    }


    public function getServiceByCategory(){
        $get_service = Service::where('category_id',$_GET['id'])->get();
        return response()->json($get_service);
    }


}
