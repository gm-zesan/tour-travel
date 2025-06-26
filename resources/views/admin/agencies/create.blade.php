@extends('admin.app')
@section('title')
Agency
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('agency.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Agency</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('agency')}}">Agency</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Agency</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('agency')}}" class="add-new">Agency<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Agency Name</label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="agency name" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Agency Owner</label>
                                    <select class="form-select custom-input single-select2" name="agency_owner_id">
                                        <option disabled selected> -- Select Agency Owner --</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('agency_owner_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('agency_owner_id') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-12">
                                    <label for="name" class="form-label custom-label">Details</label>
                                    <textarea class="form-control custom-input" name="details" id="" rows="5" style="height: auto; resize: none"></textarea>
                                    @if($errors->has('details'))
                                        <div class="error_msg">
                                            {{ $errors->first('details') }}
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
                                            <a href="{{route('agency')}}" class="btn leave-button">Leave</a>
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
