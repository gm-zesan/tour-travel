@extends('admin.app')
@section('title')
Agent Payment
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('agent_payment.update', ['id' => $agent_payment->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Agent Payment</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('agent_payment')}}">Agent Payment</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Agent Payment</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('agent_payment')}}" class="add-new">Agent Payment<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            <div class="row">
                                {{-- agent_id --}}
                                <div class="col-md-6">
                                    <label for="agent_id" class="form-label custom-label">Agent Name</label>
                                    <select class="form-select custom-input single-select2" name="agent_id" id="agent_id">
                                        <option value="">Select Agent</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ $agent->id == $agent_payment->agent_id ? 'selected' : '' }}>{{ $agent->contactBook->first_name }} {{ $agent->contactBook->last_name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('agent_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('agent_id') }}
                                        </div>
                                    @endif
                                </div>

                                

                                {{-- booking_no --}}
                                <div class="col-md-6">
                                    <label for="booking_no" class="form-label custom-label">Booking No</label>
                                    <select class="form-select custom-input single-select2" name="booking_no" id="booking_no">
                                        <option value="">Select Booking No</option>
                                        @foreach($booking_no as $booking_no)
                                            <option value="{{ $booking_no }}" {{ $booking_no == $agent_payment->booking_no ? 'selected' : '' }}>{{ $booking_no }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('booking_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('booking_no') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- payment_method --}}
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-select custom-input single-select2">
                                        <option value="">Select Payment Method</option>
                                        <option value="cash" {{ $agent_payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bank" {{ $agent_payment->payment_method == 'bank' ? 'selected' : '' }}>Bank</option>
                                        <option value="mobile" {{ $agent_payment->payment_method == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                        <option value="check" {{ $agent_payment->payment_method == 'check' ? 'selected' : '' }}>Check</option>
                                        <option value="other" {{ $agent_payment->payment_method == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @if($errors->has('payment_method'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- available_balance --}}
                                <div class="col-md-6">
                                    <label for="available_balance" class="form-label custom-label">Available Balance</label>
                                    <input type="number" class="form-control custom-input" name="available_balance" value="{{ $agent_payment->available_balance }}" id="available_balance">
                                    @if($errors->has('available_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('available_balance') }}
                                        </div>
                                    @endif
                                </div>
                                {{-- amount --}}
                                <div class="col-md-6">
                                    <label for="amount" class="form-label custom-label">Amount</label>
                                    <input type="number" class="form-control custom-input" name="amount" value="{{ $agent_payment->amount }}" id="amount">
                                    @if($errors->has('amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- received_amount --}}
                                <div class="col-md-6">
                                    <label for="received_amount" class="form-label custom-label">Received Amount</label>
                                    <input type="number" class="form-control custom-input" name="received_amount" value="{{ $agent_payment->received_amount }}" id="received_amount">
                                    @if($errors->has('received_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('received_amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- money_receipt_no --}}
                                <div class="col-md-6">
                                    <label for="money_receipt_no" class="form-label custom-label">Money Receipt No</label>
                                    <input type="text" class="form-control custom-input" name="money_receipt_no" value="{{ $agent_payment->money_receipt_no }}" id="money_receipt_no">
                                    @if($errors->has('money_receipt_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('money_receipt_no') }}
                                        </div>
                                    @endif
                                </div>



                                {{-- note --}}
                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" id="note" rows="5" style="height: auto; resize:none">{{ $agent_payment->note }}</textarea>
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
                                            <a href="{{route('agent_payment')}}" class="btn leave-button">Leave</a>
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
            $('#agent_id').change(function(){
                var agent_id = $(this).val();
                $.ajax({
                    url: "{{ route('agent_payment.get_booking_no') }}",
                    type: "GET",
                    data: {agent_id: agent_id},
                    beforeSend: function(){
                        $('#booking_no').html('<option selected disabled>Loading...</option>');
                    },
                    success: function(data){
                        $('#booking_no').empty();
                        $('#booking_no').append('<option selected disabled>Select Booking No</option>');
                        $.each(data, function(key, value){
                            $('#booking_no').append('<option value="'+value+'">'+value+'</option>');
                        });
                    }
                });
            });
        });
    </script>
@endpush
