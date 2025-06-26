@extends('admin.app')
@section('title')
    Visa Payment
@endsection

@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('visa.payment.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row g-4">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Visa Payment</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('visa') }}">Visa</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Make Visa Payment</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">
                                {{-- payment_method_id --}}
                                <div class="col-md-6 col-12">
                                    <label for="payment_method_id" class="form-label custom-label">Payment Method</label>
                                    <select class="form-select custom-input single-select2" name="payment_method_id" id="paymentMethodId">
                                        <option value="" disabled selected>Select Payment Method</option>
                                        @foreach ($payment_methods as $paymentMethod)
                                            <option value="{{ $paymentMethod->id }}">{{ $paymentMethod->payment_method }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_method_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account_no --}}
                                <div class="col-md-6 col-12">
                                    <label for="payment_account_id" class="form-label custom-label">Account No</label>
                                    <select class="form-select custom-input single-select2" name="payment_account_id" id="paymentAccountId">
                                        <option value="" disabled selected>Select Account No</option>
                                        @foreach ($payment_accounts as $paymentAccount)
                                            @if(isset($paymentAccount->mobile_banking_type))
                                                <option value="{{ $paymentAccount->id }}">{{ $paymentAccount->mobile_banking_type }} - {{ $paymentAccount->account_number }}
                                                </option>
                                            @elseif (isset($paymentAccount->bank_name))
                                                <option value="{{ $paymentAccount->id }}">{{ $paymentAccount->bank_name }} - {{ $paymentAccount->account_number }}
                                                </option>
                                            @else
                                                <option value="{{ $paymentAccount->id }}">{{ $paymentAccount->paymentMethod->payment_method }} Payment
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_account_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_account_id') }}
                                        </div>
                                    @endif
                                </div>

                                <input type="hidden" name="visa_id" value="{{ $visa->id }}">

                                {{-- net_total --}}
                                <div class="col-lg-4 col-md-6">
                                    <label for="net_total" class="form-label custom-label">Net Total (Tk.)</label>
                                    <input type="text" class="form-control custom-input" name="net_total"
                                        value="{{ $visa->net_total }}" id="net_total" readonly>
                                    @if ($errors->has('net_total'))
                                        <div class="error_msg">
                                            {{ $errors->first('net_total') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- paid --}}
                                <div class="col-lg-4 col-md-6">
                                    <label for="paid" class="form-label custom-label">Paid (Tk.)</label>
                                    <input type="number" class="form-control custom-input" name="paid"
                                        value="{{ $paid }}" id="paid" readonly>
                                    @if ($errors->has('paid'))
                                        <div class="error_msg">
                                            {{ $errors->first('paid') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- due --}}
                                <div class="col-lg-4 col-md-6">
                                    <label for="due" class="form-label custom-label">Due (Tk.)</label>
                                    <input type="number" class="form-control custom-input" name="due"
                                        value="{{ $due }}" id="due" readonly>
                                    @if ($errors->has('due'))
                                        <div class="error_msg">
                                            {{ $errors->first('due') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- amount --}}
                                <div class="col-md-6">
                                    <label for="amount" class="form-label custom-label">Amount (Tk.)</label>
                                    <input type="text" class="form-control custom-input" name="amount"
                                        placeholder="Amount in Tk." id="amount">
                                    @if ($errors->has('amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- discount --}}
                                <div class="col-md-6">
                                    <label for="discount" class="form-label custom-label">Discount (%)</label>
                                    <input type="text" class="form-control custom-input" name="discount"
                                        value="{{ $visa->discount }}" id="discount" readonly>
                                    @if ($errors->has('discount'))
                                        <div class="error_msg">
                                            {{ $errors->first('discount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- payment_date --}}
                                <div class="col-md-4">
                                    <label for="payment_date" class="form-label custom-label">Payment Date</label>
                                    <input type="date" class="form-control custom-input" name="payment_date"
                                        value="{{ $payment_date }}" id="payment_date" readonly>
                                    @if ($errors->has('payment_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- money_receipt_no --}}
                                <div class="col-md-8">
                                    <label for="money_receipt_no" class="form-label custom-label">Money Receipt No</label>
                                    <input type="text" class="form-control custom-input" name="money_receipt_no"
                                        placeholder="Money Receipt No" id="money_receipt_no">
                                    @if ($errors->has('money_receipt_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('money_receipt_no') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- note --}}
                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" style="resize: none" placeholder="Note" id="note"
                                        rows="3"></textarea>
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
                                            <a href="{{ route('visa') }}" class="btn leave-button">Leave</a>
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
        $(function() {
            $(document).on('change', '#paymentMethodId', function() {
                var paymentMethodId = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: "{{ route('get-account-by-method') }}",
                    data: {
                        id: paymentMethodId
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        var option = '';
                        option += '<option value="" disabled selected> Select Account No </option>';
                        $.each(response.payment_accounts, function(key, value) {
                            if(value.payment_method_id == 2){
                                option += '<option value="' + value.id + '">' + value.bank_name + ' - ' + value.account_number +
                                    '</option>';
                            }else if(value.payment_method_id == 3){
                                option += '<option value="' + value.id + '">' + value.mobile_banking_type + ' - ' + value.account_number +
                                '</option>';
                            }else if(value.payment_method_id == 1){
                                option += '<option value="' + value.id + '">' + response.payment_method + ' Payment </option>';
                            }else{
                                option += '<option> No result found</option>';
                            }
                        });
                        var paymentAccountId = $('#paymentAccountId');
                        paymentAccountId.empty();
                        paymentAccountId.append(option);
                    }

                });
            })
        })
    </script>
    
@endpush
