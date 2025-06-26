@extends('admin.app')
@section('title')
Air Ticket
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('air_ticket.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Air Ticket</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('air_ticket')}}">Air Ticket</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Air Ticket</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('air_ticket')}}" class="add-new">Air Ticket<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">

                                {{-- client name --}}
                                <div class="col-md-6">
                                    <label for="client_id" class="form-label custom-label">Client Name</label>
                                    <select class="form-select custom-input single-select2" name="client_id">
                                        <option value="">Select Client</option>
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('client_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('client_id') }}
                                        </div>
                                    @endif
                                </div>
                                {{-- vendor  --}}
                                <div class="col-md-6">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        <option value="">Select Agent</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('vendor_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('vendor_id') }}
                                        </div>
                                    @endif
                                </div>
                                {{-- agent_id --}}
                                <div class="col-md-6">
                                    <label for="agent_id" class="form-label custom-label">Agent</label>
                                    <select class="form-select custom-input single-select2" name="agent_id">
                                        <option value="">Select Agent</option>
                                        @foreach ($agents as $agent)
                                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('agent_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('agent_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- airline_id --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Airlines Name</label>
                                    <select class="form-select custom-input single-select2" name="airline_id">
                                        <option value="" disabled selected> -- Select Airline --</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}">{{ $airline->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('airline_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('airline_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- sales_by --}}
                                <div class="col-md-6">
                                    <label for="sales_by" class="form-label custom-label">Sales By</label>
                                    <select class="form-select custom-input single-select2" name="sales_by">
                                        <option value="">Select Sales By</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('sales_by'))
                                        <div class="error_msg">
                                            {{ $errors->first('sales_by') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- sale_date --}}
                                <div class="col-md-6">
                                    <label for="sales_date" class="form-label custom-label">Sales Date</label>
                                    <input type="date" class="form-control custom-input" name="sales_date" placeholder="sale date" id="sales_date">
                                    @if($errors->has('sales_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('sales_date') }}
                                        </div>
                                    @endif
                                </div>
                                {{-- invoice_no --}}
                                <div class="col-md-6">
                                    <label for="invoice_no" class="form-label custom-label">Invoice No</label>
                                    <input type="text" class="form-control custom-input" name="invoice_no" placeholder="invoice no" id="invoice_no">
                                    @if($errors->has('invoice_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('invoice_no') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- due_date --}}
                                <div class="col-md-6">
                                    <label for="due_date" class="form-label custom-label">Due Date</label>
                                    <input type="date" class="form-control custom-input" name="due_date" placeholder="due date" id="due_date">
                                    @if($errors->has('due_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('due_date') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- ticket_no --}}
                                <div class="col-md-6">
                                    <label for="ticket_no" class="form-label custom-label">Ticket No</label>
                                    <input type="text" class="form-control custom-input" name="ticket_no" placeholder="ticket no" id="ticket_no">
                                    @if($errors->has('ticket_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('ticket_no') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- gross_fare --}}
                                <div class="col-md-6">
                                    <label for="gross_fare" class="form-label custom-label">Gross Fare</label>
                                    <input type="text" class="form-control custom-input" name="gross_fare" placeholder="Gross Fare" id="gross_fare">
                                    @if($errors->has('gross_fare'))
                                        <div class="error_msg">
                                            {{ $errors->first('gross_fare') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- base_fare --}}
                                <div class="col-md-6">
                                    <label for="base_fare" class="form-label custom-label">Base Fare</label>
                                    <input type="text" class="form-control custom-input" name="base_fare" placeholder="Base Fare" id="base_fare">
                                    @if($errors->has('base_fare'))
                                        <div class="error_msg">
                                            {{ $errors->first('base_fare') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- commission_in_percentage --}}
                                <div class="col-md-6">
                                    <label for="commission_in_percentage" class="form-label custom-label">Commission In Percentage</label>
                                    <input type="text" class="form-control custom-input" name="commission_in_percentage" placeholder="Commission In Percentage" id="commission_in_percentage">
                                    @if($errors->has('commission_in_percentage'))
                                        <div class="error_msg">
                                            {{ $errors->first('commission_in_percentage') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- commission_amount --}}
                                <div class="col-md-6">
                                    <label for="commission_amount" class="form-label custom-label">Commission Amount</label>
                                    <input type="text" class="form-control custom-input" name="commission_amount" placeholder="Commission Amount" id="commission_amount">
                                    @if($errors->has('commission_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('commission_amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- discount --}}
                                <div class="col-md-6">
                                    <label for="discount" class="form-label custom-label">Discount</label>
                                    <input type="text" class="form-control custom-input" name="discount" placeholder="Discount" id="discount">
                                    @if($errors->has('discount'))
                                        <div class="error_msg">
                                            {{ $errors->first('discount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- bonus --}}
                                <div class="col-md-6">
                                    <label for="bonus" class="form-label custom-label">Bonus</label>
                                    <input type="text" class="form-control custom-input" name="bonus" placeholder="Bonus" id="bonus">
                                    @if($errors->has('bonus'))
                                        <div class="error_msg">
                                            {{ $errors->first('bonus') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- extra_fee --}}

                                <div class="col-md-6">
                                    <label for="extra_fee" class="form-label custom-label">Extra Fee</label>
                                    <input type="text" class="form-control custom-input" name="extra_fee" placeholder="Extra Fee" id="extra_fee">
                                    @if($errors->has('extra_fee'))
                                        <div class="error_msg">
                                            {{ $errors->first('extra_fee') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- other_expence --}}
                                <div class="col-md-6">
                                    <label for="other_expense" class="form-label custom-label">Other Expence</label>
                                    <input type="text" class="form-control custom-input" name="other_expense" placeholder="Other Expense" id="other_expense">
                                    @if($errors->has('other_expense'))
                                        <div class="error_msg">
                                            {{ $errors->first('other_expense') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- vat --}}
                                <div class="col-md-6">
                                    <label for="vat" class="form-label custom-label">Vat</label>
                                    <input type="text" class="form-control custom-input" name="vat" placeholder="Vat" id="vat">
                                    @if($errors->has('vat'))
                                        <div class="error_msg">
                                            {{ $errors->first('vat') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- tax --}}
                                <div class="col-md-6">
                                    <label for="tax" class="form-label custom-label">Tax</label>
                                    <input type="text" class="form-control custom-input" name="tax" placeholder="Tax" id="tax">
                                    @if($errors->has('tax'))
                                        <div class="error_msg">
                                            {{ $errors->first('tax') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- pnr_no --}}

                                <div class="col-md-6">
                                    <label for="pnr_no" class="form-label custom-label">PNR No</label>
                                    <input type="text" class="form-control custom-input" name="pnr_no" placeholder="PNR No" id="pnr_no">
                                    @if($errors->has('pnr_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('pnr_no') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- gds --}}
                                <div class="col-md-6">
                                    <label for="gds" class="form-label custom-label">GDS</label>
                                    <input type="text" class="form-control custom-input" name="gds" placeholder="GDS" id="gds">
                                    @if($errors->has('gds'))
                                        <div class="error_msg">
                                            {{ $errors->first('gds') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- issue_date --}}
                                <div class="col-md-6">
                                    <label for="issue_date" class="form-label custom-label">Issue Date</label>
                                    <input type="date" class="form-control custom-input" name="issue_date" placeholder="Issue Date" id="issue_date">
                                    @if($errors->has('issue_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('issue_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- journey_date --}}
                                <div class="col-md-6">
                                    <label for="journey_date" class="form-label custom-label">Journey Date</label>
                                    <input type="date" class="form-control custom-input" name="journey_date" placeholder="Journey Date" id="journey_date">
                                    @if($errors->has('journey_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('journey_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- return_date --}}
                                <div class="col-md-6">
                                    <label for="return_date" class="form-label custom-label">Return Date</label>
                                    <input type="date" class="form-control custom-input" name="return_date" placeholder="Return Date" id="return_date">
                                    @if($errors->has('return_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- airticket_class --}}
                                <div class="col-md-6">
                                    <label for="airticket_class" class="form-label custom-label">Airticket Class</label>
                                    <input type="text" class="form-control custom-input" name="airticket_class" placeholder="Airticket Class" id="airticket_class">
                                    @if($errors->has('airticket_class'))
                                        <div class="error_msg">
                                            {{ $errors->first('airticket_class') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- airticket_type --}}
                                <div class="col-md-6">
                                    <label for="airticket_type" class="form-label custom-label">Airticket Type</label>
                                    <input type="text" class="form-control custom-input" name="airticket_type" placeholder="Airticket Type" id="airticket_type">
                                    @if($errors->has('airticket_type'))
                                        <div class="error_msg">
                                            {{ $errors->first('airticket_type') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- client_price --}}
                                <div class="col-md-6">
                                    <label for="client_price" class="form-label custom-label">Client Price</label>
                                    <input type="text" class="form-control custom-input" name="client_price" placeholder="Client Price" id="client_price">
                                    @if($errors->has('client_price'))
                                        <div class="error_msg">
                                            {{ $errors->first('client_price') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- profit --}}
                                <div class="col-md-6">
                                    <label for="profit" class="form-label custom-label">Profit</label>
                                    <input type="text" class="form-control custom-input" name="profit" placeholder="Profit" id="profit">
                                    @if($errors->has('profit'))
                                        <div class="error_msg">
                                            {{ $errors->first('profit') }}
                                        </div>
                                    @endif
                                </div>


                            </div>
                        </div>
                    </div>
                </div>


                

                <div class="col-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Action</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn submit-button">Save
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('air_ticket')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>


            </div>
        </form>
    </div>

@endsection

@push('custom-scripts')
    <script>
        $('.submit-button').click(function(){
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>
@endpush
