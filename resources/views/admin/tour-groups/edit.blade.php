@extends('admin.app')
@section('title')
Tour Group
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('tour_group.update', ['id' => $tour_group->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Tour Group</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('tour_group')}}">Tour Group</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Tour Group</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('tour_group')}}" class="add-new">Tour Group<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="tour_name" class="form-label custom-label">Tour Name</label>
                                    <input type="text" class="form-control custom-input" name="tour_name" value="{{$tour_group->tour_name}}" id="tour_name">
                                    @if($errors->has('tour_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('tour_name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="participant_no" class="form-label custom-label">Participant No</label>
                                    <input type="text" class="form-control custom-input" name="participant_no" value="{{ $tour_group->participant_no }}" id="participant_no">
                                    @if($errors->has('participant_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('participant_no') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label custom-label">Status</label>
                                    <select class="form-select custom-input single-select2" name="status" id="status">
                                        <option value="1" {{ $tour_group->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0"{{ $tour_group->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @if($errors->has('status'))
                                        <div class="error_msg">
                                            {{ $errors->first('status') }}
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
                                            <a href="{{route('tour_group')}}" class="btn leave-button">Leave</a>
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
