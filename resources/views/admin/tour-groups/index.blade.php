@extends('admin.app')
@section('title')
    Tour Group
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
                            <div class="table-title">Tour Group</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Tour Group</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('tour_group')}}" class="add-new">Tour Group<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Tour Name</th>
                                    <th scope="col">Participant No</th>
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
                <form action="{{ isset($tour_group)?route('tour_group.update', ['id' => $tour_group->id]):route('tour_group.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Tour Group</div>
                                    </div>
                                    <button type="submit" class="btn add-new">{{ isset($tour_group)?'Update':'Save' }}
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="tour_name" class="form-label custom-label">Tour Name</label>
                                            <input type="text" class="form-control custom-input" name="tour_name" id="tour_name"
                                            @if(isset($tour_group))
                                                value="{{ $tour_group->tour_name }}"
                                            @else
                                                placeholder="Tour Name"
                                            @endif
                                            >
                                            @if($errors->has('tour_name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('tour_name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="participant_no" class="form-label custom-label">Participant No</label>
                                            <input type="text" class="form-control custom-input" name="participant_no" id="participant_no"
                                                @if(isset($tour_group))
                                                    value="{{ $tour_group->participant_no }}"
                                                @else
                                                    placeholder="Participant No"
                                                @endif

                                            >
                                            @if($errors->has('participant_no'))
                                                <div class="error_msg">
                                                    {{ $errors->first('participant_no') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-md-12">
                                            <label for="status" class="form-label custom-label">Status</label>
                                            <select class="form-select custom-input single-select2" name="status" id="status">
                                                @if(!isset($tour_group))
                                                    <option selected disabled>Select Status</option>
                                                @endif
                                                <option value="1"
                                                    @if (isset($tour_group))
                                                    {{ $tour_group->status == 1 ? 'selected' : '' }}
                                                    @endif
                                                >Active</option>
                                                <option value="0"
                                                    @if (isset($tour_group))
                                                    {{ $tour_group->status == 0 ? 'selected' : '' }}
                                                    @endif
                                                >Inactive</option>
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
        var listUrl = SITEURL + '/dashboard/tour_group';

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
                    { data: 'tour_name', name: 'tour_name', orderable: true },
                    { data: 'participant_no', name: 'participant_no', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/tour_group/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/tour_group/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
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
