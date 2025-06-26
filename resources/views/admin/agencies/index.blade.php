@extends('admin.app')
@section('title')
    Agency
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
                                    <li class="breadcrumb-item active" aria-current="page">Agency</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('agency.create')}}" class="add-new">Create Agency<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Agency Name</th>
                                    <th scope="col">Agency Owner</th>
                                    <th scope="col">Details</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <form action="{{ isset($agency) ? route('agency.update', ['id' => $agency->id]) : route('agency.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Agency</div>
                                    </div>
                                    <button type="submit" class="btn add-new">Save
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Agency Name</label>
                                            <input type="text" class="form-control custom-input" name="name" id="name"
                                                @if (isset($agency))
                                                    value="{{ $agency->name }}"
                                                @else
                                                    placeholder="Agency Name"
                                                @endif
                                            >
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Agency Owner</label>
                                            <select class="form-select custom-input single-select2" name="agency_owner_id">
                                                @if (!isset($agency))
                                                    <option disabled selected> -- Select Agency Owner --</option>
                                                @endif
                                                

                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}" 
                                                    {{ isset($agency) && $agency->agency_owner_id == $user->id ? 'selected' : '' }}
                                                        >{{ $user->name }}</option>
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
                                            <textarea class="form-control custom-input" name="details" id="" rows="5"
                                            @if (!isset($agency))
                                                placeholder="Agency Details"
                                            @endif
                                            style="height: auto; resize: none;">
                                                @if (isset($agency))
                                                    {{ $agency->details }}
                                                @endif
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
        
        
                        
        
                        {{-- <div class="col-4">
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
                        </div> --}}
        
        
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
        var listUrl = SITEURL + '/dashboard/agency';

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
                    { data: 'agency_owner_id', name: 'agency_owner_id', orderable: true },
                    { data: 'details', name: 'details', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/agency/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/agency/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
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
