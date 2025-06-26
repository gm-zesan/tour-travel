<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Passenger;
use App\Models\VisaDocument;
use Illuminate\Http\Request;
use DataTables;
class VisaDocumentController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax())
        {
            $visaDocuments = VisaDocument::select('visa_id')->distinct()->get();
            
            return DataTables::of($visaDocuments)
                ->addIndexColumn()
                ->addColumn('client', function($row){
                    return $row->visa->client->name;
                })
                ->addColumn('passenger', function($row){
                    return $row->visa->passenger->name;
                })
                ->addColumn('name', function($row){
                    $documentNames = VisaDocument::where('visa_id', $row->visa_id)->pluck('name')->unique();
                    return $documentNames->implode(', ');
                })
                ->addColumn('action-btn', function($row){
                    return $row->visa_id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.visa-documents.index');
    }

    public function create()
    {
        $clients = Client::all();
        $passengers = Passenger::all();
        $visaDocuments = VisaDocument::select('visa_id')->distinct()->get();
        return view('admin.visa-documents.create',['clients' => $clients, 'passengers' => $passengers, 'visaDocuments' => $visaDocuments]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ], [
            'name.required' => 'The document name field is required.',
        ]);
        $data = $request->all();
        if(isset($data['documents']) && $data['documents'] != null && is_array($data['documents'])){
            $documents = $data['documents'];
            $destinationPath = 'upload/visa/documents/';
            
            foreach($documents as $document){
                $documentValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $document->getClientOriginalExtension();
                $document->move($destinationPath, $documentValue);
                $visaDocument = new VisaDocument();
                $visaDocument->visa_id = $data['visa_id'];
                $visaDocument->name = $data['name'];
                $visaDocument->documents = $documentValue;
                $visaDocument->save();
            }
        }else{
            $visaDocument = new VisaDocument();
            $visaDocument->visa_id = $data['visa_id'];
            $visaDocument->name = $data['name'];
            $visaDocument->save();
        }
        return redirect()->route('visa-document')->with('success', 'Visa Document created successfully');
    }

    public function show($visa_id)
    {
        $visaDocuments = VisaDocument::where('visa_id', $visa_id)->get();
        $visaPassenger = VisaDocument::where('visa_id', $visa_id)->first();
        return view('admin.visa-documents.show', [
            'visaDocuments' => $visaDocuments,
            'visaPassenger' => $visaPassenger,
        ]);
    }

    public function delete($visa_id){
        $visaDocument = VisaDocument::where('visa_id', $visa_id)->get();
        foreach($visaDocument as $document){
            $document->delete();
        }
        return redirect()->route('visa-document')->with('success', 'Visa Document deleted successfully');
    }

    public function getPassengerByClient()
    {
        $get_passenger = Passenger::where('client_id',$_GET['id'])->get();
        return response()->json($get_passenger);
    }
}
