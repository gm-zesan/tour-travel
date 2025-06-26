@extends($location . '.layouts.app')

@section('title')
    Package Booking
@endsection


@section('content')
    <main class="overflow-hidden">
        <div class="inner_home" style="background-image: url({{ asset($locationURL . '/img/home_bg-2.jpg')}});">
           <div class="container">
               <h1>{{ $package->name }}</h1>
           </div>
       </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-11 col-sm-10 col-md-10 col-lg-6 col-xl-7 text-center p-0 mt-3 mb-2">
                    <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                        <form action="{{ route('customer.package.booking.store') }}" method="post" id="msform">
                            @csrf
                            <!-- progressbar -->
                            <ul id="progressbar">
                                <li class="active" id="account"><strong>Billed Info</strong></li>
                                {{-- <li id="personal"><strong>Passenger Info</strong></li> --}}
                                <li id="payment"><strong>Package Info</strong></li>
                                {{-- <li id="confirm"><strong>Finish</strong></li> --}}
                            </ul>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                            </div> <br> 
                            <!-- fieldsets -->
                            <fieldset>
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="fs-title">Billed Information</h2>
                                        </div>
                                        <div class="col-5">
                                            <h2 class="steps">Step 1 - 2</h2>
                                        </div>
                                    </div> 
                                    <div class="row">
                                        
                                        <input type="hidden" name="source" value="website"/>
                                        <input type="hidden" name="booking_person_count" value="{{ $total_person_count }}"/>
                                        <input type="hidden" name="package_id" value="{{ $package->id }}"/>
                                        
                                        <div class="col-md-6">
                                            <label for="usr4" class="fieldlabels">First Name: *</label>
                                            <input class="valid_input" type="text" name="first_name" placeholder="First Name"/>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="usr5" class="fieldlabels">Last Name: *</label>
                                            <input class="valid_input" type="text" name="last_name" placeholder="Last Name"/>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="fieldlabels">Biller Type: *</label>
                                            <select name="client_type_id" class="select2 valid_input">
                                                @foreach ($clientTypes as $clientType)
                                                    <option value="{{ $clientType->id }}">
                                                        {{ $clientType->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label class="fieldlabels">Contact Number: *</label>
                                            <input class="valid_input" type="number" name="phone_no" placeholder="Contact Number"/>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label class="fieldlabels">Email Address: *</label>
                                            <input class="valid_input" type="email" name="email" placeholder="Email Address"/>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label class="fieldlabels">Gender: *</label>
                                            <select name="country_id" class="select2 valid_input">
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label class="fieldlabels">National ID: *</label>
                                            <input class="valid_input" type="text" name="nid" placeholder="National ID"/>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label class="fieldlabels">Trade License (optional): </label>
                                            <input type="text" name="trade_license" placeholder="Trade License"/>
                                        </div>
                                    </div>
                                </div> 
                                <input type="button" name="next" class="next action-button" value="Next" />
                            </fieldset>
                            {{-- <fieldset>
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="fs-title">Passenger Information:</h2>
                                        </div>
                                        <div class="col-5">
                                            <h2 class="steps">Step 2 - 4</h2>
                                        </div>
                                    </div> 
                                    <label  for="usr4" class="fieldlabels">Passenger Type: *</label>
                                    <select  id="usr4" tabIndex="5" required>
                                        <option>Adults</option>
                                        <option>Child</option>
                                        <option>infants</option>
                                    </select>
                                    <label for="usr5" class="fieldlabels">Full Name: *</label> 
                                    <input id="usr5" type="text" name="fname" placeholder="Full Name" tabIndex="6" required /> 

                                    <label for="usr6" class="fieldlabels">Email: *</label> 
                                    <input id="usr6" type="email" name="lname" placeholder="Email" tabIndex="7" required /> 

                                    <label for="usr7" class="fieldlabels">NID Number: *</label> 
                                    <input id="usr7" type="text" name="phno" placeholder="NID Number" tabIndex="8" required /> 

                                    <label for="usr8" class="fieldlabels">Passport Number: *</label> 
                                    <input id="usr8" type="text" name="phno" placeholder="Passport Number" tabIndex="9" required /> 

                                    <label for="usr9" class="fieldlabels">Contact Number: *</label> 
                                    <input id="usr9" type="text" name="phno" placeholder="Contact Number" tabIndex="10" required /> 

                                    <a href="#" class="hotel_btn">Add Passenger</a>
                                </div> 
                                <input type="button" name="next" class="next action-button" value="Next" /> 
                                <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                            </fieldset> --}}
                            <fieldset>
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="fs-title">Package Information:</h2>
                                        </div>
                                        <div class="col-5">
                                            <h2 class="steps">Step 2 - 2</h2>
                                        </div>
                                    </div> 
                                    <table>
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center trans_ection cus_font">
                                                PACKAGE INFROMATION
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="width: 50%;"><strong>Package Name</strong></td>
                                                <td style="width: 50%;" class="text_right">{{ $package->name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Duration</strong></td>
                                                <td class="text_right">{{ $package->duration }} {{ $package->duration > 1 ? 'Days' : 'Day' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Start Date</strong></td>
                                                <td class="text_right">{{ $package->start_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>End Date</strong></td>
                                                <td class="text_right">{{ $package->end_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Number Of Passenger(s)</strong></td>
                                                <td class="text_right">
                                                    @if($adult_count > 0)
                                                        {{ $adult_count }} Adult(s),
                                                    @endif
                                                    @if($children_count > 0)
                                                        {{ $children_count }} Child(ren),
                                                    @endif
                                                    @if($infant_count > 0)
                                                        {{ $infant_count }} Infant(s)
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Service(s) Included</strong></td>
                                                <td class="text_right">
                                                    @if($package->visa_service)
                                                        VISA,
                                                    @endif
                                                    @if($package->ticket_service)
                                                        AIR Ticket,
                                                    @endif
                                                    @if($package->hotel_service)
                                                        Hotel (Makkah & Madinah),
                                                    @endif
                                                    @if($package->transport_service)
                                                        Transport,
                                                    @endif 
                                                    @if($package->other_service)
                                                        @foreach ($package->services as $service)
                                                            {{ $service->name }}
                                                            @if(!$loop->last)
                                                                ,
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Amount</strong></td>
                                                <td class="text_right"><strong>{{ $package->total_payable }} {{ $currency }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <input type="submit" name="next" class="action-button" value="Book"/> 
                                <input type="button" name="previous" class="previous action-button-previous" value="Previous"/>
                            </fieldset>
                            {{-- <fieldset>
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="fs-title">Finish:</h2>
                                        </div>
                                        <div class="col-5">
                                            <h2 class="steps">Step 4 - 4</h2>
                                        </div>
                                    </div> <br><br>
                                    <h2 class="purple-text text-center"><strong>SUCCESS !</strong></h2> <br>
                                    <div class="row justify-content-center">
                                        <div class="col-3"> <img src="{{ asset($locationURL . '/img/check-mark.svg') }}" class="fit-image"> </div>
                                    </div> <br><br>
                                    <div class="row justify-content-center">
                                        <div class="col-7 text-center">
                                            <h5 class="purple-text text-center">You Have Successfully Signed Up</h5>
                                        </div>
                                    </div>
                                </div>
                            </fieldset> --}}
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

