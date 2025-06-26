<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Client;
use App\Models\Company;
use App\Models\Country;
use App\Models\Passenger;
use App\Models\PaymentAccount;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Visa;
use App\Models\VisaPayment;
use App\Models\VisaStatus;
use App\Models\VisaType;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Str;
class VisaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:visa-list', ['only' => ['index']]);
        $this->middleware('permission:visa-create', ['only' => ['create','store']]);
        $this->middleware('permission:visa-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:visa-show', ['only' => ['show']]);
        $this->middleware('permission:visa-make-payment', ['only' => ['makePayment']]);
        $this->middleware('permission:visa-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $visas = Visa::get()->all();
            return DataTables::of($visas)
                ->addIndexColumn()
                ->addColumn('client_id', function($row){
                    return $row->passenger->name;
                })
                ->addColumn('sales_by', function($row){
                    return $row->salesBy->name;
                })
                ->addColumn('sale_date', function($row){
                    return date('d M, Y', strtotime($row->sale_date));
                })
                ->addColumn('agent_id', function($row){
                    return $row->agent->name;
                })
                ->addColumn('passenger_id', function($row){
                    return $row->passenger->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.visas.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $passengers = Passenger::get()->all();
        $countries = Country::get()->all();
        $services = Service::get()->all();
        $visa_types = VisaType::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        return view('admin.visas.create', [
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'passengers' => $passengers,
            'countries' => $countries,
            'services' => $services,
            'visa_types' => $visa_types,
            'payment_methods' => $payment_methods,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'client_id' => 'required',
            'sales_by' => 'required',
            'invoice_no' => 'required',
            'sale_date' => 'required',
            'due_date' => 'required',
            'agent_id' => 'required',
        ],[
            'client_id.required' => 'Please select a client',
            'sales_by.required' => 'Please select a user',
            'invoice_no.required' => 'Please enter invoice number',
            'sale_date.required' => 'Please select sale date',
            'due_date.required' => 'Please select due date',
            'agent_id.required' => 'Please select an agent',
        ]);

        $data = $request->all();
        $newVisa = Visa::create($data);

        VisaStatus::create([
            'visa_id' => $newVisa->id,
            'status' => 'Pending',
            'note' => $data['note']
        ]);
        return redirect()->route('visa')->with('success', 'Visa created successfully');
    }

    public function show($id)
    {
        $visa = Visa::findOrFail($id);
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $passengers = Passenger::get()->all();
        $countries = Country::get()->all();
        $services = Service::get()->all();
        $visa_types = VisaType::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        $visa_payments = VisaPayment::where('visa_id', $id)->get()->all();
        $company = Company::first();
        $visa_statuses = VisaStatus::where('visa_id', $id)->get()->groupBy('status');



        return view('admin.visas.show', [
            'visa' => $visa,
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'passengers' => $passengers,
            'countries' => $countries,
            'services' => $services,
            'visa_types' => $visa_types,
            'payment_methods' => $payment_methods,
            'visa_payments' => $visa_payments,
            'payment_count' => count($visa_payments),
            'company' => $company,
            'visa_statuses' => $visa_statuses,
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $visa = Visa::findOrFail($id);
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $passengers = Passenger::get()->all();
        $countries = Country::get()->all();
        $services = Service::get()->all();
        $visa_types = VisaType::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        return view('admin.visas.edit', [
            'visa' => $visa,
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'passengers' => $passengers,
            'countries' => $countries,
            'services' => $services,
            'visa_types' => $visa_types,
            'payment_methods' => $payment_methods,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'client_id' => 'required',
            'sales_by' => 'required',
            'invoice_no' => 'required',
            'sale_date' => 'required',
            'due_date' => 'required',
            'agent_id' => 'required',
        ],[
            'client_id.required' => 'Please select a client',
            'sales_by.required' => 'Please select a user',
            'invoice_no.required' => 'Please enter invoice number',
            'sale_date.required' => 'Please select sale date',
            'due_date.required' => 'Please select due date',
            'agent_id.required' => 'Please select an agent',
        ]);

        $data = $request->all();
        $visa = Visa::findOrFail($id);
        $visa->update($data);

        return redirect()->route('visa')->with('success', 'Visa updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $visa = Visa::findOrFail($id);
        $visa->delete();
        return redirect()->route('visa')->with('success', 'Visa deleted successfully');
    }












    public function makePayment($id)
    {
        $visa = Visa::findOrFail($id);
        $payment_methods = PaymentMethod::get()->all();
        $payment_accounts = PaymentAccount::get()->all();
        $passengers = Passenger::get()->all();
        $today = date('Y-m-d');
        $paid = VisaPayment::where('visa_id', $id)->sum('amount');
        $due = number_format((float)$visa->net_total - $paid, 2, '.', '');

        return view('admin.visas.make-payment', [
            'payment_methods' => $payment_methods,
            'payment_accounts' => $payment_accounts,
            'passengers' => $passengers,
            'visa' => $visa,
            'paid' => $paid,
            'due' => $due,
            'payment_date' => $today,
        ]);
    }

    public function paymentStore(Request $request)
    {
        $this->validate($request, [
            'payment_method_id' => 'required',
            'amount' => 'required',
            'discount' => 'required',
            'money_receipt_no' => 'required',
        ],[
            'payment_method_id.required' => 'Please select a Payment Method',
            'amount.required' => 'Please enter Amount',
            'discount.required' => 'Please enter Discount',
            'money_receipt_no.required' => 'Please Enter Money Receipt No',
        ]);

        
        $data = $request->all();
        // dd($data);
        VisaPayment::create($data);

        return redirect()->route('visa')->with('success', 'Visa Payment created successfully');
    }

    public function printVisaInvoice($id){
        $visa = Visa::findOrFail($id);
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $passengers = Passenger::get()->all();
        $countries = Country::get()->all();
        $services = Service::get()->all();
        $visa_types = VisaType::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        $visa_payments = VisaPayment::where('visa_id', $id)->get()->all();
        return view('admin.visas.print-invoice', [
            'visa' => $visa,
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'passengers' => $passengers,
            'countries' => $countries,
            'services' => $services,
            'visa_types' => $visa_types,
            'payment_methods' => $payment_methods,
            'visa_payments' => $visa_payments,
        ]);
    }
    
    public function receipt($id)
    {
        $visa = Visa::findOrFail($id);
        return view('admin.visas.receipt', [
            'visa' => $visa,
        ]);
    }

    

    public function individualPayment($id, $payment_id)
    {
        $visa = Visa::findOrFail($id);
        $payment = VisaPayment::findOrFail($payment_id);
        $payment->amount_in_words = $this->numberToWord($payment->amount);
        $total_paid = VisaPayment::where('visa_id', $id)->sum('amount');
        $visa->due = $visa->net_total - $total_paid;
        $company = Company::first();
        return view('admin.visas.receipt', [
            'visa' => $visa,
            'payment' => $payment,
            'company' => $company,
        ]);
    }

    public function printVisaPaymentMoneyReceipt($id){
        $payment = VisaPayment::findOrFail($id);
        $visa = Visa::findOrFail($payment->visa_id);
        $payment->amount_in_words = $this->numberToWord($payment->amount);
        $total_paid = VisaPayment::where('visa_id', $id)->sum('amount');
        $visa->due = $visa->net_total - $total_paid;
        $company = Company::first();
        return view('admin.visas.print-money-receipt', [
            'visa' => $visa,
            'payment' => $payment,
            'company' => $company,
        ]);
    }


    public function numberToWord($num = ''){
        $num    = ( string ) ( ( int ) $num );
        
        if( ( int ) ( $num ) && ctype_digit( $num ) )
        {
            $words  = array( );
             
            $num    = str_replace( array( ',' , ' ' ) , '' , trim( $num ) );
             
            $list1  = array('','one','two','three','four','five','six','seven',
                'eight','nine','ten','eleven','twelve','thirteen','fourteen',
                'fifteen','sixteen','seventeen','eighteen','nineteen');
             
            $list2  = array('','ten','twenty','thirty','forty','fifty','sixty',
                'seventy','eighty','ninety','hundred');
             
            $list3  = array('','thousand','million','billion','trillion',
                'quadrillion','quintillion','sextillion','septillion',
                'octillion','nonillion','decillion','undecillion',
                'duodecillion','tredecillion','quattuordecillion',
                'quindecillion','sexdecillion','septendecillion',
                'octodecillion','novemdecillion','vigintillion');
             
            $num_length = strlen( $num );
            $levels = ( int ) ( ( $num_length + 2 ) / 3 );
            $max_length = $levels * 3;
            $num    = substr( '00'.$num , -$max_length );
            $num_levels = str_split( $num , 3 );
             
            foreach( $num_levels as $num_part )
            {
                $levels--;
                $hundreds   = ( int ) ( $num_part / 100 );
                $hundreds   = ( $hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ( $hundreds == 1 ? '' : 's' ) . ' ' : '' );
                $tens       = ( int ) ( $num_part % 100 );
                $singles    = '';
                 
                if( $tens < 20 ) { $tens = ( $tens ? ' ' . $list1[$tens] . ' ' : '' ); } else { $tens = ( int ) ( $tens / 10 ); $tens = ' ' . $list2[$tens] . ' '; $singles = ( int ) ( $num_part % 10 ); $singles = ' ' . $list1[$singles] . ' '; } $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_part ) ) ? ' ' . $list3[$levels] . ' ' : '' ); } $commas = count( $words ); if( $commas > 1 )
            {
                $commas = $commas - 1;
            }
             
            $words  = implode( ', ' , $words );
             
            $words  = trim( str_replace( ' ,' , ',' , ucwords( $words ) )  , ', ' );
            if( $commas )
            {
                $words  = str_replace( ',' , ' and' , $words );
            }
             
            return $words;
        }
        else if( ! ( ( int ) $num ) )
        {
            return 'Zero';
        }
        return '';
    }
}
