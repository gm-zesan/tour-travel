@extends('admin.app')
@section('title')
Booking Payment
@endsection

@push('custom-style')
    <style>
        .btn-receipt {
            color: #3546dc;
            background-color: #d1d6f3;
            margin-left: 5px;
            text-decoration: none;
            height: 25px;
            width: 25px;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease-in-out;
            &:hover {
                background-color: #3546dc;
                color: #d1d6f3;
            }
        }
        .btn-delete {
            color: #dc3545;
            background-color: #f3d1d4;
            margin-left: 5px;
            text-decoration: none;
            height: 25px;
            width: 25px;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease-in-out;
            &:hover {
                background-color: #dc3545;
                color: #f3d1d4;
            }
        }
        table tr{
            vertical-align: middle;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('umrah_booking.payment.store', ['id' => $booking->id])  }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-xxl-8 col-lg-7">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Booking Payment</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('umrah_booking.list')}}">Booking</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Make Payment</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">

                                <div class="text-end" style="font-size: 14px">
                                    <p>
                                        <strong>Total Payable Amount</strong>
                                        <span class="text-danger" style="width: 120px; display: inline-block">{{ $booking->payable_amount }} </span>
                                    </p>
                                    <p>
                                        <strong class="ms-3">Total Paid Amount</strong>
                                        <span class="text-success" style="width: 120px; display: inline-block">{{ $total_paid_amount }} </span>
                                    </p>
                                    <p>
                                        <strong> Due Amount</strong>
                                        <span class="text-danger" style="width: 120px; display: inline-block">{{ $dueAmount }} </span>
                                    </p>
                                </div>
                                
                                @if($dueAmount > 0)
                                    
                                    <div class="col-md-6">
                                        <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                        <select name="payment_method" id="payment_method" class="form-select custom-input single-select2">
                                            <option selected disabled>Select Payment Method</option>
                                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                                            <option value="mobile" {{ old('payment_method') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                            <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @if($errors->has('payment_method'))
                                            <div class="error_msg">
                                                {{ $errors->first('payment_method') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label for="transaction_no" class="form-label custom-label">Transaction No</label>
                                        <input type="text" class="form-control custom-input" name="transaction_no" placeholder="transaction no" id="transaction_no">
                                        @if($errors->has('transaction_no'))
                                            <div class="error_msg">
                                                {{ $errors->first('transaction_no') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label for="amount" class="form-label custom-label">Amount</label>
                                        <input type="number" class="form-control custom-input" name="amount" placeholder="amount" id="amount" value="{{ old('amount') }}">
                                        @if($errors->has('amount'))
                                            <div class="error_msg">
                                                {{ $errors->first('amount') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-12">
                                        <label for="note" class="form-label custom-label">Note</label>
                                        <textarea class="form-control custom-input" name="note" id="note" rows="5" style="height: auto; resize:none"></textarea>
                                        @if($errors->has('note'))
                                            <div class="error_msg">
                                                {{ $errors->first('note') }}
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="col-12">
                                        <div class="alert alert-success" role="alert">
                                            <h4 class="alert-heading">Payment Completed!</h4>
                                            <p>There is no due amount for this booking.</p>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>


                

                <div class="col-xxl-4 col-lg-5">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Action</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn submit-button">Pay Now
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('umrah_booking.list')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Transaction Details</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <table class="table w-100">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Date</th>
                                                        <th scope="col">Method</th>
                                                        <th scope="col">Amount</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($payments as $payment)
                                                        <tr>
                                                            <td>{{ $payment->created_at->format('d-m-Y') }}</td>
                                                            <td>{{ $payment->payment_method }}</td>
                                                            <td>{{ $payment->amount }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <a href="{{ route('booking.payment-receipt',['id'=>$booking->id,'payment_id'=>$payment->id]) }}" class="btn btn-receipt"><i class="ri-file-list-2-line"></i></a>
                                                                    {{-- cancel payment --}}
                                                                    <a href="{{ route('booking.payment-cancel',['id'=>$payment->id]) }}" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            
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
