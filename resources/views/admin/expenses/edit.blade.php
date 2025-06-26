@extends('admin.app')
@section('title')
    Expense
@endsection
@section('content')


<div class="container-fluid my-3">
    <form action="{{ route('expense.update', ['id' => $expense->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-md-8 col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Expense</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('expense')}}">Expense</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page"> Edit Expense</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="{{route('expense')}}" class="add-new">Expense<i class="ms-1 ri-list-ordered-2"></i></a>
                    </div>
                    <div class="card-body custom-form">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Expense Category</label>
                                <select class="form-select custom-input single-select2" name="expense_category_id">
                                    <option value="">Select Category</option>
                                    @foreach($expense_categories as $category)
                                        <option value="{{$category->id}}" {{ $category->id == $expense->expense_category_id ? 'selected' : '' }}>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('expense_category_id'))
                                    <div class="error_msg">
                                        {{ $errors->first('expense_category_id') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Amount</label>
                                <input type="number" class="form-control custom-input" name="amount" value="{{$expense->amount}}">
                                @if($errors->has('amount'))
                                    <div class="error_msg">
                                        {{ $errors->first('amount') }}
                                    </div>
                                @endif
                            </div>

                            {{-- payment_method_id --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Payment Method</label>
                                <select class="form-select custom-input single-select2" name="payment_method_id" id="paymentMethodId">
                                    @foreach($payment_methods as $payment_method)
                                        <option value="{{$payment_method->id}}" {{ $payment_method->id == $expense->payment_method_id ? 'selected' : '' }}>{{$payment_method->payment_method}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('payment_method_id'))
                                    <div class="error_msg">
                                        {{ $errors->first('payment_method_id') }}
                                    </div>
                                @endif
                            </div>

                            {{-- account_no --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Account No</label>
                                <select class="form-select custom-input single-select2" name="payment_account_id" id="paymentAccountId">
                                    @foreach($payment_accounts as $payment_account)
                                        @if(isset($payment_account->mobile_banking_type)) 
                                            <option value="{{$payment_account->id}}" {{ $payment_account->id == $expense->payment_account_id ? 'selected' : '' }}>{{$payment_account->mobile_banking_type}} - {{$payment_account->account_number}}</option>
                                        @elseif (isset($payment_account->bank_name))
                                            <option value="{{$payment_account->id}}" {{ $payment_account->id == $expense->payment_account_id ? 'selected' : '' }}>{{$payment_account->bank_name}} - {{$payment_account->account_number}}</option>
                                        @else
                                            <option value="{{$payment_account->id}}" {{ $payment_account->id == $expense->payment_account_id ? 'selected' : '' }}>{{$payment_account->paymentMethod->payment_method}} Payment</option>
                                        @endif
                                    @endforeach
                                </select>
                                @if($errors->has('payment_account_id'))
                                    <div class="error_msg">
                                        {{ $errors->first('payment_account_id') }}
                                    </div>
                                @endif
                            </div>

                            {{-- available_balance --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Available Balance</label>
                                <input type="number" class="form-control custom-input" name="available_balance" value="{{$expense->available_balance}}">
                                @if($errors->has('available_balance'))
                                    <div class="error_msg">
                                        {{ $errors->first('available_balance') }}
                                    </div>
                                @endif
                            </div>

                            {{-- total_amount --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Total Amount</label>
                                <input type="number" class="form-control custom-input" name="total_amount" value="{{$expense->total_amount}}">
                                @if($errors->has('total_amount'))
                                    <div class="error_msg">
                                        {{ $errors->first('total_amount') }}
                                    </div>
                                @endif
                            </div>

                            {{-- date --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Date</label>
                                <input type="date" class="form-control custom-input" name="date" value="{{$expense->date}}">
                                @if($errors->has('date'))
                                    <div class="error_msg">
                                        {{ $errors->first('date') }}
                                    </div>
                                @endif
                            </div>



                            <div class="col-md-12">
                                <label for="note" class="form-label custom-label">Note</label>
                                <textarea class="form-control custom-input" name="note" rows="5" style="resize: none; height: auto">{{$expense->note}}</textarea>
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



            <div class="col-md-4 col-12">
                <div class="row g-4">
                    <div class="col-12 order-last order-md-first">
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
                                        <a href="{{route('expense')}}" class="btn leave-button">Leave</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-lg-6">
                        <div class="card table-card">
                            <div class="table-header">
                                <div class="table-title">Voucher Image 1</div>
                            </div>
                            <div class="custom-form card-body">
                                <div class="image-select-file">
                                    <label class="form-label custom-label" for="voucher_image_1">
                                        <input type="hidden" id="voucher_image_1_data" class="form-control custom-input" name="voucher_image_1_data">
                                        <input type="file" id="voucher_image_1" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="voucher_image_1">
                                        <div class="user-image">
                                            <img id="voucher_image_1Preview" src="{{ isset($expense->voucher_image_1) ? asset($expense->voucher_image_1) : asset('images/admin/default.jpg') }}" alt="" class="image-preview">
                                            <img id="voucher_image_1PreviewNo" src="{{asset($expense->voucher_image_1)}}" alt="" class="image-preview d-none">
                                            <span class="formate-error voucher_image_1error"></span>
                                        </div>
                                        <span class="upload-btn">Upload Image</span>
                                    </label>
                                </div>

                                <div class="delete-btn mt-2 d-none remove-image" id="voucher_image_1Delete" onclick="removeImage('voucher_image_1')">Remove image</div>

                                @if($errors->has('voucher_image_1'))
                                    <div class="error_msg">
                                        {{ $errors->first('voucher_image_1') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="card table-card">
                            <div class="table-header">
                                <div class="table-title">Voucher Image 2</div>
                            </div>
                            <div class="custom-form card-body">
                                <div class="image-select-file">
                                    <label class="form-label custom-label" for="voucher_image_2">
                                        <input type="hidden" id="voucher_image_2_data" class="form-control custom-input" name="voucher_image_2_data">
                                        <input type="file" id="voucher_image_2" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="voucher_image_2">
                                        <div class="user-image">
                                            <img id="voucher_image_2Preview" src="{{ $expense->voucher_image_2 ? asset($expense->voucher_image_2) : asset('images/admin/default.jpg') }}" alt="" class="image-preview">
                                            <img id="voucher_image_2PreviewNo" src="{{asset($expense->voucher_image_2)}}" alt="" class="image-preview d-none">
                                            <span class="formate-error voucher_image_2error"></span>
                                        </div>
                                        <span class="upload-btn">Upload Image</span>
                                    </label>
                                </div>

                                <div class="delete-btn mt-2 d-none remove-image" id="voucher_image_2Delete" onclick="removeImage('voucher_image_2')">Remove image</div>

                                @if($errors->has('voucher_image_2'))
                                    <div class="error_msg">
                                        {{ $errors->first('voucher_image_2') }}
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
        $('.submit-button').click(function(){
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

    {{-- CK Editor --}}
    <script src="{{asset('vendor/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        setTimeout(function(){
                CKEDITOR.replace('description', {
                    filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
                    filebrowserUploadMethod: 'form'
                });
            },100);
    </script>

     
    {{-- image upload and preview js --}}
    <script>
        function imageUpload( e ) {
            console.log(e);
            var imgPath = e.value;
            var ext = imgPath.substring( imgPath.lastIndexOf( '.' ) + 1 ).toLowerCase();
            if ( ext == "gif" || ext == "png" || ext == "jpg" || ext == "jpeg") {
                readURL( e, e.id );
                $( '.' + e.id + 'error' ).hide()
                $( '#' + e.id + 'Delete' ).removeClass( 'd-none' );
            } else {
                $( '.' + e.id + 'error' ).html( 'Select a jpg, jpeg, png type image file.' ).show();
                $("#" + e.id + "_data").attr("value", "");
                $( '#' + e.id + 'Preview' ).attr( 'src', "" );
                $( '#' + e.id ).val( null );
                $( '#' + e.id + 'Delete' ).addClass( 'd-none' );
            }
        }

        var imageName;
        function readURL( input, id ) {
            if ( input.files && input.files[ 0 ] ) {
                imageName = input.files[0].name;
                var reader = new FileReader();
                reader.readAsDataURL( input.files[ 0 ] );
                reader.onload = function ( e ) {
                    $( '#' + id + 'Preview' ).removeClass( 'd-none' );
                    $( '#' + id + 'PreviewNo' ).addClass( 'd-none' );
                    $( '#' + id + 'Preview' ).attr( 'src', e.target.result ).show();
                    $( '#' + id + 'Delete' ).css( 'display', 'flex' );
                    $( '#' + id + 'Delete' ).removeClass( 'd-none' );
                    $( '#' + id + 'Name' ).html( input.files[ 0 ].name );
                    $("#" + id + "_data").attr("value", imageName);
                };
            }
        }
        function removeImage(id) {
            $( "#" + id ).val( null );
            $( '#' + id + 'Preview' ).addClass( 'd-none' );
            $( '#' + id + 'PreviewNo' ).removeClass( 'd-none' );
            $( "#" + id + "_data").attr("value", "");
            $( '#' + id + 'Name' ).html( 'Not selected' );
            $( '#' + id + 'Delete' ).css( 'display', 'none' );
            $( '#' + id + 'Delete' ).addClass( 'd-none' );
        }
    </script>

@endpush
