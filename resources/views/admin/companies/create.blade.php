@extends('admin.app')
@section('title')
Company
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('company.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Company</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('company')}}">Company</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Company</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('company')}}" class="add-new">Company<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Company Name</label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="Company name" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="contact_person" class="form-label custom-label">Contact Person</label>
                                    <input type="text" class="form-control custom-input" name="contact_person" placeholder="Pontact Person" id="contact_person">
                                    @if($errors->has('contact_person'))
                                        <div class="error_msg">
                                            {{ $errors->first('contact_person') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" placeholder="Email" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Phone No</label>
                                    <input type="text" class="form-control custom-input" name="phone" placeholder="Phone No">
                                    @if($errors->has('phone'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="designation_id" class="form-label custom-label">Designation</label>
                                    <select class="form-select custom-input single-select2" name="designation_id">
                                        <option disabled selected> -- Select Designation --</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('designation_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('designation_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="website" class="form-label custom-label">Website</label>
                                    <input type="text" class="form-control custom-input" name="website" placeholder="Website">
                                    @if($errors->has('website'))
                                        <div class="error_msg">
                                            {{ $errors->first('website') }}
                                        </div>
                                    @endif
                                </div>



                                <div class="col-12">
                                    <label for="address" class="form-label custom-label">Address</label>
                                    <textarea class="form-control custom-input" name="address" id="" rows="5" style="height: auto; resize: none" placeholder="Address"></textarea>
                                    @if($errors->has('address'))
                                        <div class="error_msg">
                                            {{ $errors->first('address') }}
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
                                            <a href="{{route('company')}}" class="btn leave-button">Leave</a>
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
