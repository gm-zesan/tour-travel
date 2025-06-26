@extends('admin.app')
@section('title')
Tour Guide
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('guide.update', ['id' => $guide->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Tour Guide</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('guide')}}">Tour Guide</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Tour Guide</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('guide')}}" class="add-new">Tour Guide<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Name</label>
                                    <input type="text" class="form-control custom-input" name="name" value="{{$guide->name}}" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-12">
                                    <label for="details" class="form-label custom-label">Details</label>
                                    <textarea class="form-control custom-input" name="details" id="details" rows="5" style="height: auto; resize: none">
                                        {{ $guide->details }}
                                    </textarea>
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
                                            <button type="submit" class="btn submit-button">Update
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('guide')}}" class="btn leave-button">Leave</a>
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
