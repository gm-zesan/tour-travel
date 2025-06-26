@extends('admin.app')
@section('title')
    Company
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
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Company</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Company</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('company.create')}}" class="add-new">Company<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Company Name</th>
                                    <th scope="col">Contact Person</th>
                                    <th scope="col">Designation</th>
                                    <th scope="col">Phone No</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Website</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            {{-- <div class="col-3">
                <form action="{{ isset($company) ? route('company.update', ['id' => $company->id]) : route('company.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Company</div>
                                    </div>
                                    <button type="submit" class="btn add-new">{{ isset($company) ? 'Update' : 'Save' }}
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Company Name</label>
                                            <input type="text" class="form-control custom-input" name="name" id="name"
                                                @if(isset($company))
                                                    value="{{ $company->name }}"
                                                @else
                                                    placeholder="Company Name"
                                                @endif
                                            >
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-md-12">
                                            <label for="contact_person" class="form-label custom-label">Contact Person</label>
                                            <input type="text" class="form-control custom-input" name="contact_person" id="contact_person"
                                                @if(isset($company))
                                                    value="{{ $company->contact_person }}"
                                                @else
                                                    placeholder="Contact Person"
                                                @endif
                                            >
                                            @if($errors->has('contact_person'))
                                                <div class="error_msg">
                                                    {{ $errors->first('contact_person') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="email" class="form-label custom-label">Email</label>
                                            <input type="email" class="form-control custom-input" name="email" id="email"
                                                @if(isset($company))
                                                    value="{{ $company->email }}"
                                                @else
                                                    placeholder="Email"
                                                @endif
                                            >
                                            @if($errors->has('email'))
                                                <div class="error_msg">
                                                    {{ $errors->first('email') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="" class="form-label custom-label">Phone No</label>
                                            <input type="text" class="form-control custom-input" name="phone"
                                                @if(isset($company))
                                                    value="{{ $company->phone }}"
                                                @else
                                                    placeholder="Phone No"
                                                @endif
                                            >
                                            @if($errors->has('phone'))
                                                <div class="error_msg">
                                                    {{ $errors->first('phone') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-md-12">
                                            <label for="designation_id" class="form-label custom-label">Designation</label>
                                            <select class="form-select custom-input single-select2" name="designation_id">
                                                @if(!isset($company))
                                                    <option disabled selected> -- Select Designation --</option>
                                                @endif
                                                @foreach ($designations as $designation)
                                                    <option value="{{ $designation->id }}"
                                                        @if(isset($company))
                                                            {{ $company->designation_id == $designation->id ? 'selected' : '' }}
                                                        @endif
                                                        >{{ $designation->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('designation_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('designation_id') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-12">
                                            <label for="address" class="form-label custom-label">Address</label>
                                            <textarea class="form-control custom-input" name="address" id="" rows="5" style="height: auto; resize: none">
                                                @if(isset($company))
                                                    {{ $company->address }}
                                                @endif
                                            </textarea>
                                            @if($errors->has('address'))
                                                <div class="error_msg">
                                                    {{ $errors->first('address') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="website" class="form-label custom-label">Website</label>
                                            <input type="text" class="form-control custom-input" name="website" id="website"
                                                @if(isset($company))
                                                    value="{{ $company->website }}"
                                                @else
                                                    placeholder="Website"
                                                @endif
                                            >
                                            @if($errors->has('website'))
                                                <div class="error_msg">
                                                    {{ $errors->first('website') }}
                                                </div>
                                            @endif
                                        </div>
        
                                    </div>
                                </div>
                            </div>
                        </div>
        
        
                        
        
                    </div>
                </form>
            </div> --}}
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
        var listUrl = SITEURL + '/dashboard/company';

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
                    { data: 'contact_person', name: 'contact_person', orderable: true },
                    { data: 'designation_id', name: 'designation_id', orderable: true },
                    { data: 'phone', name: 'phone', orderable: true },
                    { data: 'email', name: 'email', orderable: true },
                    { data: 'website', name: 'website', orderable: true },
                    { data: 'address', name: 'address', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/company/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/company/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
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
