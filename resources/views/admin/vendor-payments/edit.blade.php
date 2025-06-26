@extends('admin.app')
@section('title')
Vendor Payment
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('vendor_payment.update', ['id' => $vendor_payment->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Client</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('vendor_payment')}}">Vendor Payment</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Vendor Payment</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('vendor_payment')}}" class="add-new">Vendor Payment<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                

                                {{-- vendor --}}
                                <div class="col-md-6">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select name="vendor_id" id="vendor_id" class="form-select custom-input single-select2">
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $vendor_payment->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('vendor_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('vendor_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- present_balance --}}
                                <div class="col-md-6">
                                    <label for="present_balance" class="form-label custom-label">Present Balance</label>
                                    <input type="text" class="form-control custom-input" name="present_balance" value="{{ $vendor_payment->present_balance }}" id="present_balance">
                                    @if($errors->has('present_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('present_balance') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- payment_method --}}
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-select custom-input single-select2">
                                        <option value="">Select Payment Method</option>
                                        <option value="cash" {{ $vendor_payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bank" {{ $vendor_payment->payment_method == 'bank' ? 'selected' : '' }}>Bank</option>
                                        <option value="mobile" {{ $vendor_payment->payment_method == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                        <option value="check" {{ $vendor_payment->payment_method == 'check' ? 'selected' : '' }}>Check</option>
                                        <option value="other" {{ $vendor_payment->payment_method == 'other' ? 'selected' : '' }}>Other</option>

                                    </select>
                                    @if($errors->has('payment_method'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account --}}
                                <div class="col-md-6">
                                    <label for="account" class="form-label custom-label">Account</label>
                                    <input type="text" class="form-control custom-input" name="account" value="{{ $vendor_payment->account }}" id="account">
                                    @if($errors->has('account'))
                                        <div class="error_msg">
                                            {{ $errors->first('account') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- transaction_no --}}
                                <div class="col-md-6">
                                    <label for="transaction_no" class="form-label custom-label">Transaction No</label>
                                    <input type="text" class="form-control custom-input" name="transaction_no" value="{{ $vendor_payment->transaction_no }}" id="transaction_no">
                                    @if($errors->has('transaction_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('transaction_no') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- available_balance --}}
                                <div class="col-md-6">
                                    <label for="available_balance" class="form-label custom-label">Available Balance</label>
                                    <input type="text" class="form-control custom-input" name="available_balance" value="{{ $vendor_payment->available_balance }}" id="available_balance">
                                    @if($errors->has('available_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('available_balance') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- amount --}}

                                <div class="col-md-6">
                                    <label for="amount" class="form-label custom-label">Amount</label>
                                    <input type="text" class="form-control custom-input" name="amount" value="{{ $vendor_payment->amount }}" id="amount">
                                    @if($errors->has('amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- total_amount --}}
                                <div class="col-md-6">
                                    <label for="total_amount" class="form-label custom-label">Total Amount</label>
                                    <input type="text" class="form-control custom-input" name="total_amount" value="{{ $vendor_payment->total_amount }}" id="total_amount">
                                    @if($errors->has('total_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('total_amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- date --}}
                                <div class="col-md-6">
                                    <label for="date" class="form-label custom-label">Date</label>
                                    <input type="date" class="form-control custom-input" name="date" value="{{ $vendor_payment->date }}" id="date">
                                    @if($errors->has('date'))
                                        <div class="error_msg">
                                            {{ $errors->first('date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- note --}}
                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" id="note" rows="5" style="height: auto; resize:none">{{ $vendor_payment->note }}</textarea>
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
                                            <button type="submit" class="btn submit-button">Update
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('vendor')}}" class="btn leave-button">Leave</a>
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
