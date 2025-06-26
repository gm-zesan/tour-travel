@extends('admin.app')
@section('title')
Client
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('vendor_return.update', ['id' => $vendor_return->id]) }}" method="POST" autocomplete="off">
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
                                            <a href="{{route('vendor')}}">Client</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Client</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('vendor')}}" class="add-new">Client<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $vendor_return->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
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
                                    <input type="text" class="form-control custom-input" name="present_balance" value="{{ $vendor_return->present_balance }}" id="present_balance">
                                    @if($errors->has('present_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('present_balance') }}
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
                                                {{ $vendor_return->payment_method_id == $paymentMethod->id ? 'selected' : '' }}>
                                                {{ $paymentMethod->payment_method }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_method_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('payment_method_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- available_balance --}}
                                <div class="col-md-6">
                                    <label for="available_balance" class="form-label custom-label">Available Balance</label>
                                    <input type="text" class="form-control custom-input" name="available_balance" value="{{ $vendor_return->available_balance }}" id="available_balance">
                                    @if($errors->has('available_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('available_balance') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- return_account --}}
                                <div class="col-md-6">
                                    <label for="return_account" class="form-label custom-label">Return Account</label>
                                    <select name="return_account" id="return_account" class="form-select custom-input single-select2">
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}" {{ $account->id == $vendor_return->return_account ? 'selected' :'' }}>{{ $account->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('return_account'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_account') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- advance_amount --}}
                                <div class="col-md-6">
                                    <label for="advance_amount" class="form-label custom-label">Advance Amount</label>
                                    <input type="text" class="form-control custom-input" name="advance_amount" value="{{ $vendor_return->advance_amount }}" id="advance_amount">
                                    @if($errors->has('advance_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('advance_amount') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- <div class="col-md-6">
                                    <label for="return_balance" class="form-label custom-label">Return Balance</label>
                                    <input type="text" class="form-control custom-input" name="return_balance" value="{{ $vendor_return->return_balance }}" id="return_balance">
                                    @if($errors->has('return_balance'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_balance') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="return_amount" class="form-label custom-label">Return Amount</label>
                                    <input type="text" class="form-control custom-input" name="return_amount" value="{{ $vendor_return->return_amount }}" id="return_amount">
                                    @if($errors->has('return_amount'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_amount') }}
                                        </div>
                                    @endif
                                </div> --}}

                                {{-- return_date --}}
                                <div class="col-md-6">
                                    <label for="return_date" class="form-label custom-label">Return Date</label>
                                    <input type="date" class="form-control custom-input" name="return_date" value="{{ $vendor_return->return_date }}" id="return_date">
                                    @if($errors->has('return_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_date') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- return_note --}}

                                <div class="col-12">
                                    <label for="return_note" class="form-label custom-label">Return Note</label>
                                    <textarea name="return_note" id="return_note" cols="30" rows="5" class="form-control custom-input" style="height: auto; resize:none">{{ $vendor_return->return_note }}</textarea>
                                    @if($errors->has('return_note'))
                                        <div class="error_msg">
                                            {{ $errors->first('return_note') }}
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
                                            <a href="{{route('vendor_return')}}" class="btn leave-button">Leave</a>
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
