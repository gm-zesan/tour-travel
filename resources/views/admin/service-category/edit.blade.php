@extends('admin.app')
@section('title')
    Service Category
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('service-category.update', ['id' => $service_category->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Service Category</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('service-category')}}">Service Category</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Service Category</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('service-category')}}" class="add-new">Service Category<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="category_name" class="form-label custom-label">category_name</label>
                                    <input type="text" class="form-control custom-input" name="category_name" value="{{$service_category->category_name}}" id="category_name">
                                    @if($errors->has('category_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('category_name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="category_prefix" class="form-label custom-label">Category Prefix</label>
                                    <input type="text" class="form-control custom-input" name="category_prefix" value="{{$service_category->category_prefix}}" id="category_prefix">
                                    @if($errors->has('category_prefix'))
                                        <div class="error_msg">
                                            {{ $errors->first('category_prefix') }}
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
                                            <a href="{{route('service-category')}}" class="btn leave-button">Leave</a>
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
