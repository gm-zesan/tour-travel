@extends('admin.app')
@section('title')
    Visa
@endsection

@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('visa.update', ['id' => $visa->id]) }}" method="POST" autocomplete="off">
            @csrf
            <div class="row g-4">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Visa</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('visa') }}">Visa</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Visa</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">
                                {{-- client_id --}}
                                <div class="col-md-6">
                                    <label for="client_id" class="form-label custom-label">Client</label>
                                    <select name="client_id" id="client_id" class="form-select custom-input single-select2">
                                        <option value="">Select Client</option>
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->id }}"
                                                {{ $visa->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('client_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('client_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- sales_by --}}
                                <div class="col-md-6">
                                    <label for="sales_by" class="form-label custom-label">Sales By</label>
                                    <select name="sales_by" id="sales_by" class="form-select custom-input single-select2">
                                        <option value="">Select Sales By</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $visa->sales_by == $user->id ? 'selected' : '' }}>{{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('sales_by'))
                                        <div class="error_msg">
                                            {{ $errors->first('sales_by') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- invoice_no --}}
                                <div class="col-lg-4 col-md-6">
                                    <label for="invoice_no" class="form-label custom-label">Invoice No</label>
                                    <input type="text" class="form-control custom-input" name="invoice_no"
                                        value="{{ $visa->invoice_no }}" id="invoice_no">
                                    @if ($errors->has('invoice_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('invoice_no') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-lg-4 col-md-6">
                                    <label for="sale_date" class="form-label custom-label">Sale Date</label>
                                    <input type="date" class="form-control custom-input" name="sale_date"
                                        value="{{ $visa->sale_date }}" id="sale_date">
                                    @if ($errors->has('sale_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('sale_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- due_date --}}
                                <div class="col-lg-4 col-md-6">
                                    <label for="due_date" class="form-label custom-label">Due Date</label>
                                    <input type="date" class="form-control custom-input" name="due_date"
                                        value="{{ $visa->due_date }}" id="due_date">
                                    @if ($errors->has('due_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('due_date') }}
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
                                            <button type="submit" class="btn submit-button">Update
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ route('visa') }}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Visa Information</div>
                        </div>
                        <div class="custom-form card-body">
                            <div class="row">



                                {{-- passenger name --}}
                                <div class="col-md-4 col-12">
                                    <label for="passenger_id" class="form-label custom-label">Passenger Name</label>
                                    <select class="form-select custom-input single-select2" name="passenger_id">
                                        <option value="">Select Passenger</option>
                                        @foreach ($passengers as $passenger)
                                            <option value="{{ $passenger->id }}"
                                                {{ $visa->passenger_id == $passenger->id ? 'selected' : '' }}>
                                                {{ $passenger->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('passenger_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('passenger_id') }}
                                        </div>
                                    @endif
                                </div>




                                {{-- payment_method_id --}}
                                <div class="col-md-4 col-12">
                                    <label for="payment_method_id" class="form-label custom-label">Payment Method</label>
                                    <select class="form-select custom-input single-select2" name="payment_method_id">
                                        <option value="">Select Payment Method</option>
                                        @foreach ($payment_methods as $paymentMethod)
                                            <option value="{{ $paymentMethod->id }}"
                                                {{ $visa->payment_method_id == $paymentMethod->id ? 'selected' : '' }}>
                                                {{ $paymentMethod->payment_method }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_method_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method_id') }}
                                        </div>
                                    @endif
                                </div>



                                {{-- agent_id --}}
                                <div class="col-md-4 col-12">
                                    <label for="agent_id" class="form-label custom-label">Agent</label>
                                    <select name="agent_id" id="agent_id" class="form-select custom-input single-select2">
                                        <option value="">Select Agent</option>
                                        @foreach ($agents as $agent)
                                            <option value="{{ $agent->id }}"
                                                {{ $visa->agent_id == $agent->id ? 'selected' : '' }}>{{ $agent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('agent_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('agent_id') }}
                                        </div>
                                    @endif
                                </div>



                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Billing & Pasport Information</div>
                        </div>
                        <div class="custom-form card-body">
                            <div class="row">


                                {{-- service --}}
                                <div class="col-md-4 col-12">
                                    <label for="service_id" class="form-label custom-label">Service</label>
                                    <select class="form-select custom-input single-select2" name="service_id">
                                        <option value="">Select Service</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}"
                                                {{ $visa->service_id == $service->id ? 'selected' : '' }}>
                                                {{ $service->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('service_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('service_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- country_id --}}
                                <div class="col-md-4 col-12">
                                    <label for="country_id" class="form-label custom-label">Country</label>
                                    <select class="form-select custom-input single-select2" name="country_id">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ $visa->country_id == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('country_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('country_id') }}
                                        </div>
                                    @endif

                                </div>



                                {{-- visa_type_id --}}
                                <div class="col-md-4 col-12">
                                    <label for="visa_type_id" class="form-label custom-label">Visa Type</label>
                                    <select class="form-select custom-input single-select2" name="visa_type_id">
                                        <option value="">Select Visa Type</option>
                                        @foreach ($visa_types as $visaType)
                                            <option value="{{ $visaType->id }}"
                                                {{ $visa->visa_type_id == $visaType->id ? 'selected' : '' }}>
                                                {{ $visaType->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('visa_type_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('visa_type_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- cost_price --}}
                                <div class="col-md-4 col-12">
                                    <label for="cost_price" class="form-label custom-label">Cost Price</label>
                                    <input type="number" class="form-control custom-input" name="cost_price"
                                        value="{{ $visa->cost_price }}" id="cost_price">
                                    @if ($errors->has('cost_price'))
                                        <div class="error_msg">
                                            {{ $errors->first('cost_price') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- profit --}}
                                <div class="col-md-4 col-12">
                                    <label for="profit" class="form-label custom-label">Profit</label>
                                    <input type="number" class="form-control custom-input" name="profit"
                                        value="{{ $visa->profit }}" id="profit">
                                    @if ($errors->has('profit'))
                                        <div class="error_msg">
                                            {{ $errors->first('profit') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- vendor_id --}}
                                <div class="col-md-4 col-12">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        <option value="">Select Vendor</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}"
                                                {{ $visa->vendor_id == $vendor->id ? 'selected' : '' }}>
                                                {{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('vendor_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('vendor_id') }}
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Others Information</div>
                        </div>
                        <div class="custom-form card-body">
                            <div class="row">
                                {{-- subtotal --}}
                                <div class="col-md-4 col-12">
                                    <label for="subtotal" class="form-label custom-label">Subtotal</label>
                                    <input type="number" class="form-control custom-input" name="subtotal"
                                        value="{{ $visa->subtotal }}" id="subtotal">
                                    @if ($errors->has('subtotal'))
                                        <div class="error_msg">
                                            {{ $errors->first('subtotal') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- discount --}}
                                <div class="col-md-4 col-12">
                                    <label for="discount" class="form-label custom-label">Discount</label>
                                    <input type="number" class="form-control custom-input" name="discount"
                                        value="{{ $visa->discount }}" id="discount">
                                    @if ($errors->has('discount'))
                                        <div class="error_msg">
                                            {{ $errors->first('discount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- service_charge --}}
                                <div class="col-md-4 col-12">
                                    <label for="service_charge" class="form-label custom-label">Service Charge</label>
                                    <input type="number" class="form-control custom-input" name="service_charge"
                                        value="{{ $visa->service_charge }}" id="service_charge">
                                    @if ($errors->has('service_charge'))
                                        <div class="error_msg">
                                            {{ $errors->first('service_charge') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- vat_tax --}}
                                <div class="col-md-4 col-12">
                                    <label for="vat_tax" class="form-label custom-label">VAT/TAX</label>
                                    <input type="number" class="form-control custom-input" name="vat_tax"
                                        value="{{ $visa->vat_tax }}" id="vat_tax">
                                    @if ($errors->has('vat_tax'))
                                        <div class="error_msg">
                                            {{ $errors->first('vat_tax') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- agent_commission --}}
                                <div class="col-md-4 col-12">
                                    <label for="agent_commission" class="form-label custom-label">Agent Commission</label>
                                    <input type="number" class="form-control custom-input" name="agent_commission"
                                        value="{{ $visa->agent_commission }}" id="agent_commission">
                                    @if ($errors->has('agent_commission'))
                                        <div class="error_msg">
                                            {{ $errors->first('agent_commission') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- net_total --}}
                                <div class="col-md-4 col-12">
                                    <label for="net_total" class="form-label custom-label">Net Total</label>
                                    <input type="number" class="form-control custom-input" name="net_total"
                                        value="{{ $visa->net_total }}" id="net_total">
                                    @if ($errors->has('net_total'))
                                        <div class="error_msg">
                                            {{ $errors->first('net_total') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" id="note" rows="5" style="resize: none">{{ $visa->note }}</textarea>
                                    @if ($errors->has('note'))
                                        <div class="error_msg">
                                            {{ $errors->first('note') }}
                                        </div>
                                    @endif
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
        $('.submit-button').click(function() {
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>
@endpush
