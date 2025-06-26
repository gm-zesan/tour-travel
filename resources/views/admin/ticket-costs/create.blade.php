@extends('admin.app')
@section('title')
Ticket Cost
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('ticket_cost.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Ticket Cost</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('ticket_cost')}}">Ticket Cost</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Ticket Cost</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('ticket_cost')}}" class="add-new">Ticket Cost<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="from" class="form-label custom-label">From</label>
                                    <select class="form-select custom-input single-select2" name="from" id="from">
                                        <option selected disabled>Select place</option>
                                        @foreach($places as $place)
                                            <option value="{{$place->id}}">{{$place->name}}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('from'))
                                        <div class="error_msg">
                                            {{ $errors->first('from') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="to" class="form-label custom-label">To</label>
                                    <select class="form-select custom-input single-select2" name="to" id="to">
                                        <option selected disabled>Select place</option>
                                        @foreach($places as $place)
                                            <option value="{{$place->id}}">{{$place->name}}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('to'))
                                        <div class="error_msg">
                                            {{ $errors->first('to') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="particular" class="form-label custom-label">Particular</label>
                                    <input type="text" class="form-control custom-input" name="particular" placeholder="Particular" id="particular">
                                    @if($errors->has('particular'))
                                        <div class="error_msg">
                                            {{ $errors->first('particular') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="vendor_id" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id" id="vendor_id">
                                        <option selected disabled>Select Vendor</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('vendor_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('vendor_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="cost" class="form-label custom-label">Cost</label>
                                    <input class="form-control custom-input" name="cost" id="cost" placeholder="Cost">
                                    @if($errors->has('cost'))
                                        <div class="error_msg">
                                            {{ $errors->first('cost') }}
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
                                            <a href="{{route('ticket_cost')}}" class="btn leave-button">Leave</a>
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
