@extends('admin.app')
@section('title')
    Currency
@endsection

@push('custom-style')
   <style>
        .card-body p, .card-body h3{
            margin: 0;
        }
        .card-body h3{
            font-size: 2rem;
            font-weight: 600;
        }
        .card-body p{
            font-size: 1.2rem;
            font-weight: 500;
        }
        .currency-flag{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
   </style>
@endpush

@section('content')
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-7">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Currency</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('dashboard')}}">Dashboard</a>
                                    </li> 
                                    <li class="breadcrumb-item active" aria-current="page">Currency</li> 
                                </ol> 
                            </nav>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <img
                                    src="{{ asset('flags/'. $currency->country->flag) }}"
                                    class="img-fluid currency-flag"
                                    alt=""
                                />
                                
                            </div>
                            <div class="col-md-7">
                                <h3>{{ $currency->country->name }}</h3>
                                <p>{{ $currency->country->currency }}</p>
                                <p>{{ $currency->country->currency_symbol }}</p>
                                <p>{{ $currency->country->currency_code }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-5">
                <form action="{{ route('currency.update', ['id' => $currency->id]) }}" method="POST" autocomplete="off">
                @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Currency</div>
                                    </div>
                                    <button type="submit" class="btn add-new"> Update
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="country_id" class="form-label custom-label">Country</label>
                                            <select class="form-control custom-input single-select2" name="country_id">
                                                @if (!isset($country))
                                                    <option value="" disabled selected> -- Select Country --</option>
                                                @endif
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}"
                                                        @if (isset($country))
                                                            {{  $currency->country_id == $country->id ? 'selected' : '' }}
                                                        @endif
                                                    >{{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('country_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('country_id') }}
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
    
    


@endpush
