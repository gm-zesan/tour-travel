@extends('admin.app')
@section('title')
    Visa
@endsection

@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('visa-status.store', ['id' => $visa->id]) }}" method="POST" autocomplete="off">
            @csrf
            <div class="row g-4">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Visa</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('visa') }}">Visa Status</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Visa Status</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">

                                {{-- status --}}
                                <div class="col-md-6">
                                    <label for="status" class="form-label custom-label">Status</label>
                                    <select name="status" id="status" class="form-select custom-input single-select2">
                                        <option value="Pending" {{ $visa->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Processing" {{ $visa->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="Approved" {{ $visa->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Rejected" {{ $visa->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <div class="error_msg">
                                            {{ $errors->first('status') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12">
                                    <label for="note" class="form-label custom-label">Note</label>
                                    <textarea class="form-control custom-input" name="note" id="note" rows="5" style="resize: none"></textarea>
                                    @if ($errors->has('note'))
                                        <div class="error_msg">
                                            {{ $errors->first('note') }}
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
                                            <a href="{{ route('visa') }}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Visa Current Status</div>
                        </div>
                        <div class="custom-form card-body">
                            <div class="row">
                                <h2 class="text-center">{{ $visa->status }}</h2>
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
        $('.submit-button').click(function() {
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>
@endpush
