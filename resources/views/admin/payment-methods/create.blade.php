@extends('admin.app')
@section('title')
    Payment Method
@endsection

@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('payment_method.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Payment Method</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('payment_method') }}">Payment Method</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Payment Method</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{ route('payment_method') }}" class="add-new">Payment Method<i
                                    class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">

                                {{-- ticket_id --}}
                                <div class="col-md-6">
                                    <label for="ticket_id" class="form-label custom-label">Ticket</label>
                                    <select name="ticket_id" id="ticket_id" class="form-select custom-input single-select2">
                                        <option value="">Select Ticket</option>
                                        @foreach ($tickets as $ticket)
                                            <option value="{{ $ticket->id }}">{{ $ticket->ticket_no }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('ticket_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('ticket_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- payment_method --}}
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label custom-label">Payment Method</label>
                                    <input type="text" name="payment_method" id="payment_method"
                                        class="form-control custom-input" placeholder="Payment Method">
                                    @if ($errors->has('payment_method'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- account --}}
                                <div class="col-md-6">
                                    <label for="account" class="form-label custom-label">Account</label>
                                    <input type="text" class="form-control custom-input" name="account" id="account"
                                        placeholder="Account">
                                    @if ($errors->has('account'))
                                        <div class="error_msg">
                                            {{ $errors->first('account') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- net_total --}}
                                <div class="col-md-6">
                                    <label for="net_total" class="form-label custom-label">Net Total</label>
                                    <input type="text" class="form-control custom-input" name="net_total" id="net_total"
                                        placeholder="Net Total Amount">
                                    @if ($errors->has('net_total'))
                                        <div class="error_msg">
                                            {{ $errors->first('net_total') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- paid --}}
                                <div class="col-md-6">
                                    <label for="paid" class="form-label custom-label">Paid</label>
                                    <input type="text" class="form-control custom-input" name="paid" id="paid"
                                        placeholder="Paid Amount">
                                    @if ($errors->has('paid'))
                                        <div class="error_msg">
                                            {{ $errors->first('paid') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- due --}}
                                <div class="col-md-6">
                                    <label for="due" class="form-label custom-label">Due</label>
                                    <input type="text" class="form-control custom-input" name="due" id="due"
                                        placeholder="Due Amount">
                                    @if ($errors->has('due'))
                                        <div class="error_msg">
                                            {{ $errors->first('due') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- discount --}}
                                <div class="col-md-6">
                                    <label for="discount" class="form-label custom-label">Discount</label>
                                    <input type="text" class="form-control custom-input" name="discount" id="discount"
                                        placeholder="Discount">
                                    @if ($errors->has('discount'))
                                        <div class="error_msg">
                                            {{ $errors->first('discount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- date --}}
                                <div class="col-md-6">
                                    <label for="date" class="form-label custom-label">Payment Date</label>
                                    <input type="date" class="form-control custom-input" name="date" id="date">
                                    @if ($errors->has('date'))
                                        <div class="error_msg">
                                            {{ $errors->first('date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- money_receipt_no --}}
                                <div class="col-md-6">
                                    <label for="money_receipt_no" class="form-label custom-label">Money Receipt No</label>
                                    <input type="text" class="form-control custom-input" name="money_receipt_no"
                                        id="money_receipt_no" placeholder="Money Receipt No">
                                    @if ($errors->has('money_receipt_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('money_receipt_no') }}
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
                                            <a href="{{ route('payment_method') }}" class="btn leave-button">Leave</a>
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
@endpush
