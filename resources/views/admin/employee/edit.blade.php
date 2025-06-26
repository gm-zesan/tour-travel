@extends('admin.app')
@section('title')
    Employee
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('employee.update', ['id' => $employee->id]) }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Employee</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('employee')}}">Employee</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Employee</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('employee')}}" class="add-new">Employee<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Employee Name</label>
                                    <input type="text" class="form-control custom-input" name="name" value="{{ $employee->name }}" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" value="{{ $employee->email }}" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label custom-label">Phone</label>
                                    <input type="text" class="form-control custom-input" name="phone" value="{{ $employee->phone }}" id="phone">
                                    @if($errors->has('phone'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label custom-label">Date of Birth</label>
                                    <input type="date" class="form-control custom-input" name="date_of_birth" value="{{ $employee->date_of_birth }}" id="date_of_birth">
                                    @if($errors->has('date_of_birth'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_birth') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="blood_group" class="form-label custom-label">Blood Group</label>
                                    <select class="form-select custom-input single-select2" name="blood_group" id="blood_group">
                                        <option value="A+" {{ $employee->blood_group == 'A+' ? 'selected' : '' }}>A+</option>
                                        <option value="B+" {{ $employee->blood_group == 'B+' ? 'selected' : '' }}>B+</option>
                                        <option value="AB+" {{ $employee->blood_group == 'AB+' ? 'selected' : '' }}>AB+</option>
                                        <option value="O+" {{ $employee->blood_group == 'O+' ? 'selected' : '' }}>O+</option>
                                        <option value="A-" {{ $employee->blood_group == 'A-' ? 'selected' : '' }}>A-</option>
                                        <option value="B-" {{ $employee->blood_group == 'B-' ? 'selected' : '' }}>B-</option>
                                        <option value="AB-" {{ $employee->blood_group == 'AB-' ? 'selected' : '' }}>AB-</option>
                                        <option value="O-" {{ $employee->blood_group == 'O-' ? 'selected' : '' }}>O-</option>
                                        <option value="unknown" {{ $employee->blood_group == 'unknown' ? 'selected' : '' }}>Unknown</option>
                                    </select>
                                    @if($errors->has('blood_group'))
                                        <div class="error_msg">
                                            {{ $errors->first('blood_group') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-12">
                                    <label for="address" class="form-label custom-label">Address</label>
                                    <textarea class="form-control custom-input" name="address" id="" cols="30" rows="5" style="height: auto; resize: none">{{ $employee->address }}</textarea>
                                    @if($errors->has('address'))
                                        <div class="error_msg">
                                            {{ $errors->first('address') }}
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
                                            <a href="{{route('employee')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Professional Information</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="idcard_no" class="form-label custom-label">Id Card</label>
                                            <input type="text" class="form-control custom-input" name="idcard_no" value="{{ $employee->idcard_no }}" id="idcard_no" readonly>
                                            @if($errors->has('idcard_no'))
                                                <div class="error_msg">
                                                    {{ $errors->first('idcard_no') }}
                                                </div>
                                            @endif
                                        </div>

                                        
                                        
                                        <div class="col-md-6">
                                            <label for="status" class="form-label custom-label">Status</label>
                                            <select class="form-select custom-input single-select2" name="status" id="status">
                                                <option value="1" {{ $employee->status == 1 ? 'selected' : '' }}>Active</option>
                                                <option value="0"{{ $employee->status == 0 ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @if($errors->has('status'))
                                                <div class="error_msg">
                                                    {{ $errors->first('status') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="department" class="form-label custom-label">Department</label>
                                            <select class="form-select custom-input single-select2" name="department_id" id="department">
                                                <option selected disabled>Select Department</option>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->id }}" {{ $employee->department_id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('department_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('department_id') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-12">
                                            <label for="designation" class="form-label custom-label">Designation</label>
                                            <select class="form-select custom-input single-select2" name="designation_id" id="designation">
                                                @foreach($designations as $designation)
                                                    <option value="{{ $designation->id }}" {{ $employee->designation_id == $designation->id ? 'selected' : '' }}>{{ $designation->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('designation_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('designation_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- appointment_date --}}
                                        <div class="col-md-6">
                                            <label for="appointment_date" class="form-label custom-label">Appointment Date</label>
                                            <input type="date" class="form-control custom-input" name="appointment_date" value="{{ $employee->appointment_date }}" id="appointment_date">
                                            @if($errors->has('appointment_date'))
                                                <div class="error_msg">
                                                    {{ $errors->first('appointment_date') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- joining date --}}
                                        <div class="col-md-6">
                                            <label for="joining_date" class="form-label custom-label">Joining Date</label>
                                            <input type="date" class="form-control custom-input" name="joining_date" value="{{ $employee->joining_date }}" id="joining_date">
                                            @if($errors->has('joining_date'))
                                                <div class="error_msg">
                                                    {{ $errors->first('joining_date') }}
                                                </div>
                                            @endif
                                        </div>


                                        
                                        <div class="col-12">
                                            <label for="salary" class="form-label custom-label">Salary</label>
                                            <input type="text" class="form-control custom-input" name="salary" value="{{ $employee->salary }}" id="salary">
                                            @if($errors->has('salary'))
                                                <div class="error_msg">
                                                    {{ $errors->first('salary') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="commission" class="form-label custom-label">Commission</label>
                                            <input type="text" class="form-control custom-input" name="commission" value="{{ $employee->commission }}" id="commission">
                                            @if($errors->has('commission'))
                                                <div class="error_msg">
                                                    {{ $errors->first('commission') }}
                                                </div>
                                            @endif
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
