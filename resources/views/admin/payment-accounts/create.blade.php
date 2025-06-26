@extends('admin.app')
@section('title')
    Payment Account
@endsection

@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('payment_account.store') }}" method="POST" autocomplete="off">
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
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('payment_account') }}">Payment Account</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Payment Account</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{ route('payment_account') }}" class="add-new">Payment Account<i
                                    class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">
                                {{-- payment_method_id --}}
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <select class="form-control custom-input single-select2" name="payment_method_id" id="payment_method" onchange="paymentMethodWiseField()">
                                        <option value="" disabled selected>Select Payment Method</option>
                                        @foreach ($paymentMethods as $payment_method)
                                            <option value="{{ $payment_method->id }}">{{ $payment_method->payment_method }}</option>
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
                                    <input type="text" class="form-control custom-input" name="account_name" id="account_name"
                                        placeholder="Account Name">
                                    @if ($errors->has('account_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('account_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account_number --}}
                                <div class="col-md-6">
                                    <label for="account_number" class="form-label custom-label">Account Number</label>
                                    <input type="number" class="form-control custom-input" name="account_number" id="account_number"
                                        placeholder="Account Number">
                                    @if ($errors->has('account_number'))
                                        <div class="error_msg">
                                            {{ $errors->first('account_number') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- mobile_banking_type --}}
                                <div class="col-md-6 d-none" id="mobile_banking_type">
                                    <label class="form-label custom-label">Mobile Banking Type</label>
                                    <select class="form-control custom-input single-select2" name="mobile_banking_type">
                                        <option value="" disabled selected>Select Mobile Banking Type</option>
                                        <option value="Bkash(Agent)">Bkash(Agent)</option>
                                        <option value="Bkash(Personal)">Bkash(Personal)</option>
                                        <option value="Bkash(Merchant)">Bkash(Merchant)</option>
                                        <option value="Rocket(Agent)">Rocket(Agent)</option>
                                        <option value="Rocket(Personal)">Rocket(Personal)</option>
                                        <option value="Rocket(Merchant)">Rocket(Merchant)</option>
                                        <option value="Nagad(Agent)">Nagad(Agent)</option>
                                        <option value="Nagad(Personal)">Nagad(Personal)</option>
                                        <option value="Nagad(Merchant)">Nagad(Merchant)</option>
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
                                    <input type="text" class="form-control custom-input" name="bank_name"
                                        placeholder="Bank Name">
                                    @if ($errors->has('bank_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('bank_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- branch_name --}}
                                <div class="col-md-6 d-none" id="branch_name" >
                                    <label class="form-label custom-label">Branch Name</label>
                                    <input type="text" class="form-control custom-input" name="branch_name"placeholder="Branch name">
                                    @if ($errors->has('branch_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('branch_name') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- routing_no --}}
                                <div class="col-md-6 d-none" id="routing_no">
                                    <label class="form-label custom-label">Routing No</label>
                                    <input type="text" class="form-control custom-input" name="routing_no" placeholder="Routing No">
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
                                            <button type="submit" class="btn submit-button">Save
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ route('payment_account') }}" class="btn leave-button">Leave</a>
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
        $('.submit-button').click(function() {
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    <script>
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
