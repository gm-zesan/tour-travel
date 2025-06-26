@extends('admin.app')
@section('title')
    Ummrah Booking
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
                            <div class="table-title">Ummrah Booking</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Ummrah Booking</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('umrah_booking.create')}}" class="add-new">New Booking<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100 dataTable" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Booking No</th>
                                    <th scope="col">Package / Service</th>
                                    <th scope="col">Biller</th>
                                    <th scope="col">Passenger</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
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
        var listUrl = SITEURL + '/dashboard/umrah-booking/list';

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
                    { data: 'booking_no', name: 'booking_no', orderable: true },
                    { data: 'package_id', name: 'package_id', orderable: true },
                    { data: 'client_id', name: 'client_id', orderable: true },
                    { data: 'passengers', name: 'passengers', orderable: true },
                    { data: 'payable_amount', name: 'payable_amount', orderable: true },
                    { data: 'status', name: 'status', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">'; 

                            btn1 += '<a href="' + SITEURL + '/dashboard/umrah-booking/invoice/' + data.id + '"title="invoice" class="btn btn-edit"><i class="ri-file-paper-2-line"></i></a>';
                            
                            // btn1 += '<a href="' + SITEURL + '/dashboard/umrah-booking/invoice/download/' + data.id + '"title="download-invoice" class="btn btn-show"><i class="ri-download-line"></i></a>';

                            btn1 += '<a href="' + SITEURL + '/dashboard/umrah-booking/passenger-info-edit/' + data.id + '"title="passenger-info" class="btn btn-show"><i class="ri-user-add-line"></i></a>';

                            btn1 += '<a title="payment" href="'+SITEURL+'/dashboard/umrah-booking/payment/'+data.id +'" class="btn btn-receipt"><i class="ri-money-dollar-box-line"></i></a>';
                            
                            btn1 += '<a href="' + SITEURL + '/dashboard/umrah-booking/status/' + data.id + '" title="booking-cancel" class="btn btn-delete"><i class="ri-close-line"></i></a>';
                            btn1 += '</div>';
                            return btn1;
                        }
                    }
                ],
                order: [[0, 'desc']]
            });
        });
    </script>


@endpush
