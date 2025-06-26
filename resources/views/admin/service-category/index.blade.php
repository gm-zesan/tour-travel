@extends('admin.app')
@section('title')
    Service Category
@endsection

@push('custom-style')
   {{-- Datatable css  --}}
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
@endpush

@section('content')
    {{-- Data Table --}}
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-7">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Service Category</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Service Category</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('service-category')}}" class="add-new">Service Category<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Category Name</th>
                                    <th scope="col">Category Prefix</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-5">
                <form action="{{ isset($service_category) ? route('service-category.update', ['id' => $service_category->id]) :route('service-category.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Service Category</div>
                                    </div>
                                    {{-- <a href="{{route('service-category')}}" class="add-new">Service Category<i class="ms-1 ri-list-ordered-2"></i></a> --}}
                                    <button type="submit" class="btn add-new">{{ isset($service_category) ? 'Update' : 'Save' }}
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="category_name" class="form-label custom-label">category_name</label>
                                            <input type="text" class="form-control custom-input" name="category_name" id="category_name"
                                            @if(isset($service_category))
                                                value="{{ $service_category->category_name }}"
                                            @else
                                                placeholder="Category name"
                                            @endif
                                            >
                                            @if($errors->has('category_name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('category_name') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-md-12">
                                            <label for="category_prefix" class="form-label custom-label">Category Prefix</label>
                                            <input type="text" class="form-control custom-input" name="category_prefix" id="category_prefix"  
                                            @if(isset($service_category))
                                                value="{{ $service_category->category_prefix }}"
                                            @else
                                                placeholder="Category prefix"
                                            @endif
                                            >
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
        
        
                        
        
        
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('custom-scripts')
    {{-- sweet alert --}}
    @if(Session::has('success'))
        <script>
            swal("success", "{{ Session::get('success') }}", "success", {
                timer: 1000,
                button: false,
            });
        </script>
    @endif
    {{-- Data table --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.js" defer></script>



    {{-- Datatable Ajax Call --}}
    <script type="text/javascript">
        var listUrl = SITEURL + '/dashboard/service-category';

        $(document).ready( function () {
            var table = $('#data-table').DataTable({
                processing: true,
                responsive: true,
                serverSide: true,
                fixedHeader: true,
                "pageLength": 20,
                "lengthMenu": [ 20, 50, 100, 500 ],
                ajax: {
                    url: listUrl,
                    type: 'GET'
                },
                columns: [
                    { data: 'id', name: 'id', orderable: true },
                    { data: 'category_name', name: 'category_name', orderable: true },
                    { data: 'category_prefix', name: 'category_prefix', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/service-category/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/service-category/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
                            btn1 += '</div>';
                            return btn1;
                        }
                    }
                ],
                order: [[0, 'asc']]
            });
        });
    </script>


@endpush
