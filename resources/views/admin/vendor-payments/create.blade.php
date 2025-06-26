@extends('admin.app')
@section('title')
Vendor Payment
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('vendor_payment.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Vendor</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('vendor_payment')}}">Vendor Payment</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Vendor Payment</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('vendor_payment')}}" class="add-new">Vendor Payment<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">

                                <div class="col-md-6">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        <option disabled selected> -- Select Vendor --</option>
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


                                <div class="col-md-6">
                                    <label for="present_balance" class="form-label custom-label">Present Balance</label>
                                    <input type="text" class="form-control custom-input" name="present_balance" placeholder="Present Balance" id="present_balance">
                                    @if($errors->has('present_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('present_balance') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-select custom-input single-select2">
                                        <option selected disabled>Select Payment Method</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank</option>
                                        <option value="mobile">Mobile</option>
                                        <option value="check">Check</option>
                                        <option value="other">Other</option>
                                    </select>
                                    @if($errors->has('payment_method'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="account" class="form-label custom-label">Account</label>
                                    <input type="text" class="form-control custom-input" name="account" placeholder="Account" id="account">
                                    @if($errors->has('account'))
                                        <div class="error_msg">
                                            {{ $errors->first('account') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- transaction_no --}}
                                <div class="col-md-6">
                                    <label for="transaction_no" class="form-label custom-label">Transaction No</label>
                                    <input type="text" class="form-control custom-input" name="transaction_no" placeholder="Transaction No" id="transaction_no">
                                    @if($errors->has('transaction_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('transaction_no') }}
                                        </div>
                                    @endif
                                </div>

                                

                                
                                <div class="col-md-6">
                                    <label for="available_balance" class="form-label custom-label">Available Balance</label>
                                    <input type="text" class="form-control custom-input" name="available_balance" placeholder="Available Balance" id="available_balance">
                                    @if($errors->has('available_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('available_balance') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- amount --}}
                                <div class="col-md-6">
                                    <label for="amount" class="form-label custom-label">Amount</label>
                                    <input type="text" class="form-control custom-input" name="amount" placeholder="Amount" id="amount">
                                    @if($errors->has('amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- total amount --}}
                                <div class="col-md-6">
                                    <label for="total_amount" class="form-label custom-label">Total Amount</label>
                                    <input type="text" class="form-control custom-input" name="total_amount" placeholder="Total Amount" id="total_amount">
                                    @if($errors->has('total_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('total_amount') }}
                                        </div>
                                    @endif
                                </div>
                                

                                {{-- date --}}
                                <div class="col-md-6">
                                    <label for="date" class="form-label custom-label">Date</label>
                                    <input type="date" class="form-control custom-input" name="date" placeholder="Date" id="date">
                                    @if($errors->has('date'))
                                        <div class="error_msg">
                                            {{ $errors->first('date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- note --}}
                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" id="note" rows="5" style="height: auto; resize:none"></textarea>
                                    @if($errors->has('note'))
                                        <div class="error_msg">
                                            {{ $errors->first('note') }}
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
                                            <a href="{{route('vendor_payment')}}" class="btn leave-button">Leave</a>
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
