@extends('admin.app')
@section('title')
Payment Account
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('payment_account.update', ['id' => $payment_account->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Payment Account</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('payment_account')}}">Payment Account</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Payment Account</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('payment_account')}}" class="add-new">Payment Account<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <input type="hidden" value="{{ $payment_account->paymentMethod->payment_method }}" id="get_payment_type">

                                {{-- payment_method_id --}}
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <select class="form-control custom-input single-select2" name="payment_method_id" id="payment_method" onchange="paymentMethodWiseField()">
                                        @foreach ($paymentMethods as $payment_method)
                                            <option value="{{ $payment_method->id }}" {{ $payment_method->id == $payment_account->payment_method_id ? 'selected' : '' }}>{{ $payment_method->payment_method }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_method_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account_name --}}
                                <div class="col-md-6">
                                    <label for="account_name" class="form-label custom-label">Account Name</label>
                                    <input type="text" class="form-control custom-input" id="account_name" name="account_name" value="{{ $payment_account->account_name }}">
                                    @if ($errors->has('account_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('account_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account_number --}}
                                <div class="col-md-6">
                                    <label for="account_number" class="form-label custom-label">Account Number</label>
                                    <input type="text" class="form-control custom-input" id="account_number" name="account_number" value="{{ $payment_account->account_number }}">
                                    @if ($errors->has('account_number'))
                                        <div class="error_msg">
                                            {{ $errors->first('account_number') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- mobile_banking_type --}}
                                <div class="col-md-6 d-none" id="mobile_banking_type">
                                    <label class="form-label custom-label">Mobile Banking Type</label>
                                    <select class="form-control custom-input single-select2" name="mobile_banking_type" >
                                        <option value="Bkash(Agent)" {{ $payment_account->mobile_banking_type == 'Bkash(Agent)' ? 'selected' : '' }}>Bkash(Agent)</option>
                                        <option value="Bkash(Personal)" {{ $payment_account->mobile_banking_type == 'Bkash(Personal)' ? 'selected' : '' }}>Bkash(Personal)</option>
                                        <option value="Bkash(Merchant)" {{ $payment_account->mobile_banking_type == 'Bkash(Merchant)' ? 'selected' : '' }}>Bkash(Merchant)</option>
                                        <select value="Rocket(Agent)" {{ $payment_account->mobile_banking_type == 'Rocket(Agent)' ? 'selected' : '' }}>Rocket(Agent)</select>
                                        <select value="Rocket(Personal)" {{ $payment_account->mobile_banking_type == 'Rocket(Personal)' ? 'selected' : '' }}>Rocket(Personal)</select>
                                        <select value="Rocket(Merchant)" {{ $payment_account->mobile_banking_type == 'Rocket(Merchant)' ? 'selected' : '' }}>Rocket(Merchant)</select>
                                        <select value="Nagad(Agent)" {{ $payment_account->mobile_banking_type == 'Nagad(Agent)' ? 'selected' : '' }}>Nagad(Agent)</select>
                                        <select value="Nagad(Personal)" {{ $payment_account->mobile_banking_type == 'Nagad(Personal)' ? 'selected' : '' }}>Nagad(Personal)</select>
                                        <select value="Nagad(Merchant)" {{ $payment_account->mobile_banking_type == 'Nagad(Merchant)' ? 'selected' : '' }}>Nagad(Merchant)</select>

                                    </select>
                                    @if ($errors->has('mobile_banking_type'))
                                        <div class="error_msg">
                                            {{ $errors->first('mobile_banking_type') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- bank_name --}}
                                <div class="col-md-6 d-none" id="bank_name">
                                    <label class="form-label custom-label">Bank Name</label>
                                    <input type="text" class="form-control custom-input" name="bank_name" value="{{ $payment_account->bank_name }}">
                                    @if ($errors->has('bank_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('bank_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- branch_name --}}
                                <div class="col-md-6 d-none" id="branch_name">
                                    <label class="form-label custom-label">Branch Name</label>
                                    <input type="text" class="form-control custom-input" name="branch_name" value="{{ $payment_account->branch_name }}">
                                    @if ($errors->has('branch_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('branch_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- routing_no --}}
                                <div class="col-md-6 d-none" id="routing_no">
                                    <label class="form-label custom-label">Routing Number</label>
                                    <input type="text" class="form-control custom-input" name="routing_no" value="{{ $payment_account->routing_no }}">
                                    @if ($errors->has('routing_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('routing_no') }}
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
                                            <a href="{{route('payment_account')}}" class="btn leave-button">Leave</a>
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

<script>
    $(document).ready(function(){
        var payment_type = $('#get_payment_type').val();
        if(payment_type == 'Bank'){
            $('#mobile_banking_type').addClass('d-none');
            $('#bank_name').removeClass('d-none');
            $('#branch_name').removeClass('d-none');
            $('#routing_no').removeClass('d-none');
        }else if(payment_type == 'Mobile banking'){
            $('#mobile_banking_type').removeClass('d-none');
            $('#bank_name').addClass('d-none');
            $('#branch_name').addClass('d-none');
            $('#routing_no').addClass('d-none');
        }else{
            $('#mobile_banking_type').addClass('d-none');
            $('#bank_name').addClass('d-none');
            $('#branch_name').addClass('d-none');
            $('#routing_no').addClass('d-none');
        }
    });
    function paymentMethodWiseField(){
        var payment_method = $('#payment_method').val();
        if(payment_method == '2'){
            $('#mobile_banking_type').addClass('d-none');
            $('#bank_name').removeClass('d-none');
            $('#branch_name').removeClass('d-none');
            $('#routing_no').removeClass('d-none');
            
        }else if(payment_method == '3'){
            $('#mobile_banking_type').removeClass('d-none');
            $('#bank_name').addClass('d-none');
            $('#branch_name').addClass('d-none');
            $('#routing_no').addClass('d-none');
        }else{
            $('#mobile_banking_type').addClass('d-none');
            $('#bank_name').addClass('d-none');
            $('#branch_name').addClass('d-none');
            $('#routing_no').addClass('d-none');
        }
    }
</script>
@endpush
