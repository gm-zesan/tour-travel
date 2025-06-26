@extends('admin.app')
@section('title')
    Transport Type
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
                            <div class="table-title">Transport Type</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Transport Type</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('transport_type')}}" class="add-new">Transport Type<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Transport</th>
                                    <th scope="col">Transport Number </th>
                                    <th scope="col">Capacity</th>
                                    <th scope="col">No. of Column</th>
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
                <form action="{{ isset($transport_type) ? route('transport_type.update', ['id' => $transport_type->id]) :route('transport_type.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Transport Type</div>
                                    </div>
                                    <button type="submit" class="btn add-new">{{ isset($transport_type) ? 'Update' : 'Save' }}
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Transport Type</label>
                                            <input type="text" class="form-control custom-input" name="name" id="name"
                                                @if (isset($transport_type))
                                                    value="{{ $transport_type->name }}"
                                                @else
                                                    placeholder="Transport Type"
                                                @endif
                                            >
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="number" class="form-label custom-label">Transport Number</label>
                                            <input type="text" class="form-control custom-input" name="number" id="number"
                                                @if (isset($transport_type))
                                                    value="{{ $transport_type->number }}"
                                                @else
                                                    placeholder="Transport Number"
                                                @endif
                                            >
                                            @if($errors->has('number'))
                                                <div class="error_msg">
                                                    {{ $errors->first('number') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="capacity" class="form-label custom-label">Capacity</label>
                                            <select name="capacity" id="capacity" class="single-select2 form-select">
                                                @if (!isset($transport_type))
                                                    <option disabled selected> -- No of Seat --</option>
                                                @endif
                                                <option value="52" @if (isset($transport_type)) {{ $transport_type->capacity == '52' ? 'selected' : '' }} @endif>52</option>
                                                <option value="48" @if (isset($transport_type)) {{ $transport_type->capacity == '48' ? 'selected' : '' }} @endif>48</option>
                                                <option value="42" @if (isset($transport_type)) {{ $transport_type->capacity == '42' ? 'selected' : '' }} @endif>42</option>
                                                <option value="38" @if (isset($transport_type)) {{ $transport_type->capacity == '38' ? 'selected' : '' }} @endif>38</option>
                                                <option value="36" @if (isset($transport_type)) {{ $transport_type->capacity == '36' ? 'selected' : '' }} @endif>36</option>
                                                <option value="34" @if (isset($transport_type)) {{ $transport_type->capacity == '34' ? 'selected' : '' }} @endif>34</option>
                                                <option value="32" @if (isset($transport_type)) {{ $transport_type->capacity == '32' ? 'selected' : '' }} @endif>32</option>
                                                <option value="28" @if (isset($transport_type)) {{ $transport_type->capacity == '28' ? 'selected' : '' }} @endif>28</option>
                                                <option value="16" @if (isset($transport_type)) {{ $transport_type->capacity == '16' ? 'selected' : '' }} @endif>16</option>
                                                <option value="14" @if (isset($transport_type)) {{ $transport_type->capacity == '14' ? 'selected' : '' }} @endif>14</option>
                                                <option value="12" @if (isset($transport_type)) {{ $transport_type->capacity == '12' ? 'selected' : '' }} @endif>12</option>
                                                <option value="10" @if (isset($transport_type)) {{ $transport_type->capacity == '10' ? 'selected' : '' }} @endif>10</option>
                                                <option value="8" @if (isset($transport_type)) {{ $transport_type->capacity == '8' ? 'selected' : '' }} @endif>8</option>
                                                <option value="6" @if (isset($transport_type)) {{ $transport_type->capacity == '6' ? 'selected' : '' }} @endif>6</option>
                                                <option value="4" @if (isset($transport_type)) {{ $transport_type->capacity == '4' ? 'selected' : '' }} @endif>4</option>
                                            </select>
                                            @if($errors->has('capacity'))
                                                <div class="error_msg">
                                                    {{ $errors->first('capacity') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- extra_seat --}}
                                        <div class="col-md-12">
                                            <label for="extra_seat" class="form-label custom-label">Extra Seat</label>
                                            <select name="extra_seat" id="extra_seat" class="single-select2 form-select">
                                                @if (!isset($transport_type))
                                                    <option disabled selected> -- Extra Seat --</option>
                                                @endif
                                                <option value="0" @if (isset($transport_type)) {{ $transport_type->extra_seat == '0' ? 'selected' : '' }} @endif>0</option>
                                                <option value="1" @if (isset($transport_type)) {{ $transport_type->extra_seat == '1' ? 'selected' : '' }} @endif>1</option>
                                                <option value="2" @if (isset($transport_type)) {{ $transport_type->extra_seat == '2' ? 'selected' : '' }} @endif>2</option>
                                            </select>
                                            @if($errors->has('extra_seat'))
                                                <div class="error_msg">
                                                    {{ $errors->first('extra_seat') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-12">
                                            <label for="no_of_column" class="form-label custom-label">No of Column</label>
                                            <select name="no_of_column" id="no_of_column" class="single-select2 form-select">
                                                @if (!isset($transport_type))
                                                    <option disabled selected> -- No of Column --</option>
                                                @endif
                                                <option value="4" @if (isset($transport_type)) {{ $transport_type->no_of_column == '4' ? 'selected' : '' }} @endif>4</option>
                                                <option value="3" @if (isset($transport_type)) {{ $transport_type->no_of_column == '3' ? 'selected' : '' }} @endif>3</option>
                                                <option value="2" @if (isset($transport_type)) {{ $transport_type->no_of_column == '2' ? 'selected' : '' }} @endif>2</option>
                                            </select>
                                            @if($errors->has('no_of_column'))
                                                <div class="error_msg">
                                                    {{ $errors->first('no_of_column') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="description" class="form-label custom-label">Description</label>
                                            <textarea class="form-control custom-input" name="description" id="description" rows="3"
                                                @if (isset($transport_type))
                                                    placeholder="Description"
                                                @else
                                                    placeholder="Description"
                                                @endif
                                            >{{ isset($transport_type) ? $transport_type->description : '' }}</textarea>
                                            @if($errors->has('description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('description') }}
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
        var listUrl = SITEURL + '/dashboard/transport_type';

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
                    { data: 'number', name: 'number', orderable: true },
                    { data: 'capacity', name: 'capacity', orderable: true },
                    { data: 'no_of_column', name: 'no_of_column', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/transport_type/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/transport_type/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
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
