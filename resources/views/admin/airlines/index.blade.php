@extends('admin.app')
@section('title')
    Airlines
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
                            <div class="table-title">Airlines</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Airlines</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('airlines')}}" class="add-new">Airlines<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Airlines Name</th>
                                    <th scope="col">Airport</th>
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
                <form action="{{ isset($airlines) ? route('airlines.update', ['id' => $airlines->id]) : route('airlines.store') }}" method="POST" autocomplete="off">
                @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Airlines</div>
                                    </div>
                                    {{-- <a href="{{route('airlines')}}" class="add-new">Airlines<i class="ms-1 ri-list-ordered-2"></i></a> --}}
                                    <button type="submit" class="btn add-new">{{ isset($airlines) ? 'Update' : 'Save' }}
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="airport_id" class="form-label custom-label">Airport</label>
                                            <select class="form-control custom-input single-select2" name="airport_id">
                                                @if (!isset($airlines))
                                                    <option value="" disabled selected> -- Select Airport --</option>
                                                @endif
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}"
                                                        @if (isset($airlines))
                                                            {{  $airport->id == $airlines->airport_id ? 'selected' : '' }}
                                                        @endif
                                                    >{{ $airport->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('airport_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('airport_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Airlines Name</label>
                                            <input type="text" class="form-control custom-input" name="name" id="name"
                                                @if (isset($airlines))
                                                    value="{{ $airlines->name }}"
                                                @else
                                                    placeholder="Airlines name"
                                                @endif
                                            >
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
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
        var listUrl = SITEURL + '/dashboard/airlines';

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
                    { data: 'name', name: 'name', orderable: true },
                    { data: 'airport_id', name: 'airport_id', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/airlines/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/airlines/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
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
