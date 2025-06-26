@extends('admin.app')
@section('title')
    Package
@endsection



@push('custom-style')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
@endpush



@section('content')
    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Package</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{route('package')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Package</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('package.create')}}" class="add-new">Create Package<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body" style="overflow-x: auto">
                        <table class="table dataTable w-100" id="data-table" style="min-width: 800px;">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 10%">SL NO</th>
                                    <th scope="col" style="width: 20%">Name</th>
                                    <th scope="col" style="width: 10%">Price</th>
                                    <th scope="col" style="width: 10%">Duration</th>
                                    <th scope="col" style="width: 40%">Description</th>
                                    <th scope="col" style="width: 10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('custom-scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.js" defer></script>

    <script type="text/javascript">
        var listUrl = SITEURL + '/dashboard/package';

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
                    { data: 'price', name: 'price', orderable: true },
                    { data: 'duration', name: 'duration', orderable: true },
                    { data: 'description',
                        name: 'description',
                        orderable: true,
                        render: function (data) {
                            var tmp = document.createElement("div");
                            tmp.innerHTML = data;
                            if (tmp.textContent.length > 100) {
                                return tmp.textContent.substring(0, 100) + '...';
                            }
                            return tmp.textContent || tmp.innerText || "";
                        }
                    },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            // btn1 += '<a href="' + SITEURL + '/dashboard/package/edit/' + data + '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/package/delete/' + data + '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
                            
                            btn1 += '</div>';
                            return btn1;
                        }
                    }
                ],
                order: [[0, 'desc']],
            });
        });
    </script>
@endpush
