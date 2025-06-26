        // get all service tab by select package (only for package-booking)
        $(document).on('change', '#package_id', function() {
            var package_id = $(this).val();
            if (!package_id) {
                swal('Error', 'Please select a package first', 'error');
            }

            $.ajax({
                type: 'GET',
                url: getAllServiceByPackageUrl,
                data: {
                    id: package_id
                },
                dataType: 'JSON',
                success: function(response) {
                    const services = {
                        visa: '#visaTab',
                        ticket: '#ticketTab',
                        hotel: '#hotelTab',
                        transport: '#transportTab',
                        other: '#otherTab'
                    };

                    Object.keys(services).forEach(service => {
                        if (response[`${service}_service`] !== undefined) {
                            let serviceValue = Number(response[`${service}_service`]);
                            $(services[service]).toggleClass('d-none', serviceValue !== 1);
                        }
                    });

                    const data = {
                        country_id: response.country_id,
                        visa_type: response.visa_type,
                        visa_description: response.visa_description,
                        dep_flight_type: response.dep_flight_type,
                        dep_ticket_type: response.dep_ticket_type,
                        dep_from: response.dep_from,
                        dep_to: response.dep_to,
                        dep_airline: response.dep_airline,
                        arri_flight_type: response.arri_flight_type,
                        arri_ticket_type: response.arri_ticket_type,
                        arri_from: response.arri_from,
                        arri_to: response.arri_to,
                        arri_airline: response.arri_airline,
                        ticket_description: response.ticket_description,
                        makkah_hotel_id: response.makkah_hotel_id,
                        makkah_room_type_id: response.makkah_room_type_id,
                        makkah_room_no: response.makkah_room_no,
                        makkah_person_count: response.makkah_person_count,
                        madinah_hotel_id: response.madinah_hotel_id,
                        madinah_room_type_id: response.madinah_room_type_id,
                        madinah_room_no: response.madinah_room_no,
                        madinah_person_count: response.madinah_person_count,
                        hotel_description: response.hotel_description,
                    };

                    $.each(data, function(key, value) {
                        if (value !== undefined) {
                            $('#' + key).text(value);
                        }
                    });


                    $('.wrapper_transport').empty();


                    if (Array.isArray(response.transport)) {
                        for (let i = 0; i < response.transport.length; i++) {
                            const transport = response.transport[i];
                            const transportTitle = transport.pivot.transport_title;
                            const transportDescription = transport.pivot.transport_description;

                            let single_transport = `
                                <div class="row single_transport">
                                    <div class="col-12">
                                        <div class="box_title">Transport ${i+1}</div>
                                    </div>
                                    <div class="col-xxl-4 col-xl-6 col-12">
                                        <label for="name" class="custom-label">Transport Name</label>
                                        <p class="fake-input" id="transport_name_${i+1}">${transport.name}</p>
                                        <input type="hidden" id="transport_number_${i+1}" value="${transport.number}"/>
                                        <input type="hidden" id="transport_capacity_${i+1}" value="${transport.capacity}"/>
                                        <input type="hidden" id="transport_no_of_column_${i+1}" value="${transport.no_of_column}"/>
                                        <input type="hidden" id="extra_seat_${i+1}" value="${transport.extra_seat}"/>
                                    </div>

                                    <div class="col-xxl-4 col-xl-6 col-12">
                                        <label for="seat_number" class="custom-label">Seat Number</label>
                                        <p class="fake-input" id="seat_number_${i+1}" onclick="seatOpenModal(this, ${i+1}, ${transport.id})"></p>
                                        <input type="hidden" name="transport_type_id[]" value="${transport.id}"/>
                                        <input type="hidden" id="seat_number_input_${i+1}" name="seat_numbers[]"/>
                                    </div>

                                    <div class="col-12">
                                        <label for="transport_description" class="custom-label">Description</label>
                                        <p class="fake-textarea">${transportDescription}</p>
                                    </div>
                                </div>
                            `;
                            $('.wrapper_transport').append(single_transport);
                            if (i < response.transport.length - 1) {
                                $('.wrapper_transport').append('<hr/>');
                            }
                        }
                    } else {
                        $('.wrapper_transport').append('<p>No transport available</p>');
                    }
                }
            });
        });

        // get biller information (only for package-booking)
        function getBillerInfo(value) {
            if (value === 'reset') {
                $('#biller').find('input, select:not([name="client_id"]), textarea').val('').trigger('change');
                return;
            }
            $.ajax({
                url: getBillerInfoUrl,
                type: 'GET',
                data: {
                    id: value
                },
                beforeSend: function() {
                    $('#biller').find('input, textarea').val('Loading...');
                },
                success: function(response) {
                    $('#biller select[name="client_type_id"]').val(response.client_type_id).trigger('change');
                    $('#biller input[name="first_name"]').val(response.first_name);
                    $('#biller input[name="last_name"]').val(response.last_name);
                    $('#biller input[name="email"]').val(response.email);
                    $('#biller input[name="phone_no"]').val(response.phone_no);
                    $('#biller select[name="gender"]').val(response.gender).trigger('change');
                    $('#biller textarea[name="address"]').val(response.address);
                    $('#biller input[name="nid"]').val(response.nid);

                    if (typeof response.trade_license !== 'undefined') {
                        $('#biller input[name="trade_license"]').val(response.trade_license);
                    } else {
                        $('#biller input[name="trade_license"]').val('');
                    }
                },
                error: function(xhr, status, error) {
                    swal('Error', 'Something went wrong', 'error');
                    $('#biller').find('input, select, textarea').val('').trigger('change');
                }
            });
        }

        // dynamic filtering (for custom-booking and package)
        function dynamicFiltering(e, slug) {
            let id = e.value;
            let url = dynamicFilteringUrl;
            if(id == null || id == undefined || id == ''){
                return;
            }
            let idCounter = slug.match(/\d+/)?.[0];

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    id: id,
                    slug: slug,
                    idCounter: idCounter || null
                },
                beforeSend: function() {
                    if (!$('#' + slug).attr('multiple')){
                        $('#' + slug).html('<option selected disabled>Loading...</option>');
                    }
                },
                success: function(response) {
                    let options = '';
                    if($('#' + slug).attr('multiple')) {
                        response[slug].forEach(element => {
                            options += `<option value="${element.id}">${element.name}</option>`;
                        })
                    }else{
                        if(response[slug].length > 0){
                            options += `<option selected disabled>-- Select an option --</option>`;
                            response[slug].forEach(element => {
                                options += `<option value="${element.id}">${element.name}</option>`;
                            });
                        }else{
                            options += `<option selected disabled>No data found</option>`;
                        }
                    }
                    $('#' + slug).html(options);
                },
                error: function(xhr, status, error){
                    swal('Error', 'Something went wrong', 'error');
                }
            });
        }

        // Helper function to update arrival fields based on departure values (for custom-booking and package)
        function syncDepartureToArrival() {
            if ($('.lns-checkbox input').is(':checked')) {
                let depValues = {
                    flight_type: $('select[name="dep_flight_type"]').val(),
                    ticket_type: $('select[name="dep_ticket_type"]').val(),
                    from: $('select[name="dep_from"]').val(),
                    to: $('select[name="dep_to"]').val(),
                    airline: $('select[name="dep_airline"]').val()
                };

                $('select[name="arri_flight_type"]').val(depValues.flight_type).trigger('change');
                $('select[name="arri_ticket_type"]').val(depValues.ticket_type).trigger('change');
                $('select[name="arri_from"]').val(depValues.to).trigger('change');
                $('select[name="arri_to"]').val(depValues.from).trigger('change');
                $('select[name="arri_airline"]').val(depValues.airline).trigger('change');
            }else{
                resetArrivalAndUncheck();
            }
        }

        // Update arrival fields when departure fields change (for custom-booking and package)
        function resetArrivalAndUncheck() {
            $('select[name="arri_flight_type"]').val('').trigger('change');
            $('select[name="arri_ticket_type"]').val('').trigger('change');
            $('select[name="arri_from"]').val('').trigger('change');
            $('select[name="arri_to"]').val('').trigger('change');
            $('select[name="arri_airline"]').val('').trigger('change');
            $('.lns-checkbox input').prop('checked', false);
        }

        // calculateTotalCost (for custom-booking)
        function calculateTotalCost(serviceName) {
            let totalCost = 0;
            $(`input[name="${serviceName}_cost[]"]`).each(function(index) {
                let cost = parseFloat($(this).val()) || 0;
                let personCount = parseFloat($(`input[name="${serviceName}_person_count[]"]`).eq(index).val()) || 1;
                totalCost += cost * personCount;
            });
            return totalCost;
        }

        // load-summary (for package-booking and custom-booking)
        function loadSummaryData(bookingType) {
            const currency = $('#getCurrrencyCode').val();
            
            if (bookingType === 'package') {
                const selectedPackage = $('select[name="package_id"]').find('option:selected');
                let package = selectedPackage.text();
                let packageCost = parseFloat(selectedPackage.data('price')) * parseInt($('input[name="booking_person_count"]').val() || 1) + ' ' + currency;

                if (!package || package === 'Select Package') {
                    swal('Error', 'Please select a package first', 'error');
                    return;
                }
                const services = {
                    visa: $('#visaDetails'),
                    ticket: $('#ticketDetails'),
                    hotel: $('#hotelDetails'),
                    transport: $('#transportDetails')
                };

                $.each(services, function(service, element) {
                    if (selectedPackage.data(service)) {
                        element.removeClass('d-none');
                    }
                });

                $('#setPackage').text(package);
                $('#setVisa').text($('#country_id').text() + ' - ' + $('#visa_type').text());
                $('#setPayable').text(packageCost);

                setFlightDetails('dep');
                setFlightDetails('arri');

                setHotelDetails('makkah');
                setHotelDetails('madinah');
            }

            else if (bookingType === 'custom') {
                $('.checkbox-input:checked').each(function() {
                    $('#' + $(this).data('id') + 'Details').removeClass('d-none');
                });

                let visaTotalCost = (parseFloat($('input[name="visa_cost"]').val()) || 0) * (parseInt($('input[name="visa_person_count"]').val()) || 1);
                let ticketTotalCost = (parseFloat($('input[name="ticket_cost"]').val()) || 0) * (parseInt($('input[name="ticket_person_count"]').val()) || 1);
                let otherTotalCost = parseFloat($('input[name="other_service_cost"]').val()) || 0;

                let totalPayable = visaTotalCost + ticketTotalCost + calculateTotalCost('hotel') + calculateTotalCost('transport') + otherTotalCost;
                $('#setPayable').text(totalPayable + ' ' + currency);

                $('#setVisa').text($('select[name="country_id"]').find('option:selected').text());

                setCustomFlightDetails('dep');
                setCustomFlightDetails('arri');
                setCustomHotelDetails();
            }
            setCommonInfo();

            function setFlightDetails(type) {
                $('#'+type+'FlightType').text($('#'+type+'_flight_type').text());
                $('#'+type+'TicketType').text($('#'+type+'_ticket_type').text());
                $('#'+type+'From').text($('#'+type+'_from').text());
                $('#'+type+'To').text($('#'+type+'_to').text());
                $('#'+type+'Airline').text($('#'+type+'_airline').text());
            }

            function setHotelDetails(city) {
                $('#'+city+'HotelName').text($('#'+city+'_hotel_id').text());
                $('#'+city+'RoomType').text($('#'+city+'_room_type_id').text());
                $('#'+city+'RoomNumber').text($('input[name="'+city+'_room_no"]').val());
                $('#'+city+'PersonPerRoom').text($('#'+city+'_person_count').text());
            }

            function setCustomFlightDetails(type) {
                $('#'+type+'FlightType').text($('select[name="'+type+'_flight_type"]').find('option:selected').text());
                $('#'+type+'TicketType').text($('select[name="'+type+'_ticket_type"]').find('option:selected').text());
                $('#'+type+'From').text($('select[name="'+type+'_from"]').find('option:selected').text());
                $('#'+type+'To').text($('select[name="'+type+'_to"]').find('option:selected').text());
                setAirlines(type);
            }

            function setAirlines(type) {
                let airlines = '';
                $('select[name="'+type+'_airline[]"]').find('option:selected').each(function() {
                    airlines += $(this).text() + ', ';
                });
                airlines = airlines.slice(0, -2) + '.';
                $('#'+type+'Airline').text(airlines);
            }

            function setCustomHotelDetails() {
                let hotelSummaries = '';
                $('.single_hotel').each(function(index) {
                    let location = $(this).find('select[name="location_id[]"]').find('option:selected').text();
                    let hotel = $(this).find('select[name="hotel_id[]"]').find('option:selected').text();
                    let roomType = $(this).find('select[name="room_type_id[]"]').find('option:selected').text();
                    let roomNo = $(this).find('input[name="room_no[]"]').val();
                    let personPerRoom = $(this).find('input[name="person_per_room[]"]').val();
                    hotelSummaries += `
                        <div class="col-12 single-details-wrap">
                            <strong> ${location} : </strong>
                            <p><b>${hotel}</b> <br/> Room Type: ${roomType},<br/>Room No: ${roomNo},<br/>Person Per Room: ${personPerRoom}</p>
                        </div>
                        ${index !== $('.single_hotel').length - 1 ? '<hr/>' : ''}
                    `;
                });
                $('#hotelDetails').html(hotelSummaries);
            }

            function setCommonInfo() {
                $('#sourceDetails').removeClass('d-none');
                $('#agentDetails').removeClass('d-none');
                $('#setSource').text($('input[name="source"]').val());
                $('#setAgent').text($('select[name="agent_id"]').find('option:selected').text());

                $('#bName').text($('input[name="first_name"]').val() + ' ' + $('input[name="last_name"]').val());
                $('#bEmail').text($('input[name="email"]').val());
                $('#bPhone').text($('input[name="phone_no"]').val());

                let transportSummaries = '';
                $('.single_transport').each(function(index) {
                    let transportName = bookingType === 'package' ? $('#transport_name_' + (index + 1)).text() : $(this).find('option:selected').data('name');
                    let transportNumber = bookingType === 'package' ? $('#transport_number_' + (index + 1)).val() : $(this).find('option:selected').data('number');
                    let seatNumber = bookingType === 'package' ? $('#seat_number_' + (index + 1)).text() : $(this).find('input[name="seat_number[]"]').val() || '--';
                    transportSummaries += `
                        <div class="col-12 single-details-wrap">
                            <strong> ${transportName} (${transportNumber}) : </strong>
                            <p>${seatNumber}</p>
                        </div>
                    `;
                });
                $('#transportDetails').html(transportSummaries);
            }
        }


        // seat open modal (only for package-booking)
        function seatOpenModal(element, id, transport_id) {
            let transport_name = $(element).closest('.single_transport').find(`#transport_name_${id}`).text();
            let transport_number = $(element).closest('.single_transport').find(`#transport_number_${id}`).val();
            let transport_capacity = parseInt($(element).closest('.single_transport').find(`#transport_capacity_${id}`)
                .val(), 10);
            let extra_seat = parseInt($(element).closest('.single_transport').find(`#extra_seat_${id}`).val(), 10);
            let transport_no_of_column = parseInt($(element).closest('.single_transport').find(
                `#transport_no_of_column_${id}`).val(), 10);

            $.ajax({
                type: 'GET',
                url: getTransportSeatInfoUrl,
                data: {
                    id: transport_id
                },
                dataType: 'JSON',
                success: function(response) {

                    let bookedSeats = response.bookedSeat ? response.bookedSeat.toString().split(/[\s,]+/) : [];
                    let holdSeats = response.holdSeat ? response.holdSeat.toString().split(/[\s,]+/) : [];
                    let sSeats = $(element).closest('.single_transport').find(`#seat_number_${id}`).text().split(', ');

                    if (bookedSeats.length === 1 && bookedSeats[0] === "") {
                        bookedSeats = [];
                    }
                    if (holdSeats.length === 1 && holdSeats[0] === "") {
                        holdSeats = [];
                    }
                    if(sSeats.length == 1 && sSeats[0] == ""){
                        sSeats = [];
                    }

                    $('#seat_number_modalLabel').text(`${transport_name} - ${transport_number}`);
                    $('#seat_number_modalCounter').val(id);
                    $('#total').text(transport_capacity);
                    $('#available').text(transport_capacity - bookedSeats.length - holdSeats.length);
                    
                    $('#selected').text(sSeats.length);
                    $('#booked').text(bookedSeats.length);
                    $('#hold').text(holdSeats.length);




                    const seatLayout = $('.seat-layout');
                    seatLayout.empty();


                    const columns = transport_no_of_column;
                    const totalSeats = transport_capacity;
                    const rows = Math.ceil(totalSeats / columns);
                    let seatNumber = 1;


                    let seat_no = $('#seat_number_' + id).text();
                    let selectedSeats = seat_no ? seat_no.split(', ') : [];

                    let frontSeatDiv = `
                        <div class="front_seat">
                            <div class="extra_seat_wrapper">
                                ${[...Array(extra_seat)].map((_, i) => {
                                    const seatNumber = `EX${i + 1}`;
                                    const isSelected = selectedSeats.includes(seatNumber);
                                    const isBooked = bookedSeats.includes(seatNumber);
                                    const isHeld = holdSeats.includes(seatNumber);
                                    return `<div class="seat extra_seat ${isSelected ? 'selected' : ''} ${isBooked ? 'disabled booked' : ''} ${isHeld ? 'disabled hold' : ''}" data-seat-number="${seatNumber}">${seatNumber}</div>`;
                                }).join('')}
                            </div>
                            <div class="seat driver-seat" data-seat-number="Driver">
                                Driver <i class="ri-steering-2-line"></i>
                            </div>
                        </div>
                    `;
                    seatLayout.append(frontSeatDiv).append('<hr/>');

                    $('.extra_seat').on('click', function() {
                        if ($(this).hasClass('disabled')) return;
                        $(this).toggleClass('selected');
                        $('#selected').text($('.seat.selected').length);
                    });


                    

                    for (let row = 0; row < rows; row++) {
                        const rowDiv = $('<div/>', {
                            class: 'seat-row'
                        });
                        for (let col = 0; col < columns; col++) {
                            if (seatNumber <= totalSeats) {
                                const seatLabelMain = String.fromCharCode(65 + row) + (col + 1);
                                const isSelectedMainSeat = selectedSeats.length > 0 && selectedSeats.includes(seatLabelMain);
                                const seatDiv = $('<div/>', {
                                    class: `seat ${isSelectedMainSeat ? 'selected' : ''} ${bookedSeats.includes(seatLabelMain) ? 'disabled booked' : ''} ${holdSeats.includes(seatLabelMain) ? 'disabled hold' : ''}`,
                                    text: seatLabelMain,
                                    'data-seat-number': seatLabelMain,
                                    click: function() {
                                        if ($(this).hasClass('disabled')) return;
                                        $(this).toggleClass('selected');
                                        $('#selected').text($('.seat.selected').length);
                                    }
                                });
                                rowDiv.append(seatDiv);
                                seatNumber++;
                            }
                        }
                        seatLayout.append(rowDiv);
                    }

                    $('#seat_number_modal').modal('show');
                }
            });
        }

        // get seat info (only for package-booking)
        function getSeatInfo(e) {
            let selectedSeats = $('.seat.selected').map(function() {
                return $(this).data('seat-number');
            }).get();

            let id = $('#seat_number_modalCounter').val();
            $(`#seat_number_${id}`).text(selectedSeats.join(', '));
            $(`#seat_number_input_${id}`).val(selectedSeats.join(', '));
            $('#seat_number_modal').modal('hide');
        }

        // (only for custom-booking)
        $(document).ready(function() {
            // Dynamic tab show 
            $('.checkbox-input').change(function() {
                let id = $(this).data('id') + 'Tab';
                if($(this).is(':checked')) {
                    $('#' + id).removeClass('d-none');
                }else{
                    $('#' + id).addClass('d-none');
                }
            });

            // Attach event handlers
            $('.lns-checkbox input').on('change', syncDepartureToArrival);
            $('select[name^="dep_"]').on('change', function() {
                $('.lns-checkbox input').prop('checked', false).trigger('change');
            });

            // hotel add more dynamically
            $('#addHotelBtn').click(function() {
                let hotelCount = $('.single_hotel').length+1;

                let locationOptions = '';
                let hotelOptions = '';
                let roomTypeOptions = '';

                locations.forEach(location => {
                    locationOptions += `<option value="${location.id}">${location.name}</option>`;
                });
                hotels.forEach(hotel => {
                    hotelOptions += `<option value="${hotel.id}">${hotel.name + ' ( ' + hotel.type + ' Star )'}</option>`;
                });
                room_types.forEach(room_type => {
                    roomTypeOptions += `<option value="${room_type.id}">${room_type.name}</option>`;
                });

                let hotel = `
                    <hr>
                    <div class="row single_hotel" id="hotel${hotelCount}">
                        <div class="col-12">
                            <div class="box_title">Hotel ${hotelCount} <i onclick="removeHotel(${hotelCount})" class="removeHotel ri-subtract-line"></i></div>
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="location_id" class="custom-label">Location</label>
                            <select name="location_id[]" class="form-select custom-select single-select2" onchange="dynamicFiltering(this, 'hotels${hotelCount}')">
                                <option selected disabled>Select Location</option>
                                ${locationOptions}
                            </select>
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="hotel_id" class="custom-label">Hotel</label>
                            <select class="form-select custom-input single-select2" name="hotel_id[]" id="hotels${hotelCount}" onchange="dynamicFiltering(this, 'hotelRoomTypes${hotelCount}')">
                                <option disabled selected> -- Select Hotel --</option>
                                ${hotelOptions}
                            </select>
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="name" class="custom-label">Room Type</label>
                            <select class="form-select custom-input single-select2" name="room_type_id[]" id="hotelRoomTypes${hotelCount}">
                                <option disabled selected>-- Select Room Type --</option>
                                ${roomTypeOptions}
                            </select>
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="room_no" class="custom-label">Room No</label>
                            <input type="text" class="form-control custom-input" name="room_no[]" placeholder="Room No">
                        </div>
                        
                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="person_per_room" class="custom-label">Person Per Room</label>
                            <input type="number" class="form-control custom-input" name="person_per_room[]" placeholder="Person Per Room">
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="hotel_cost" class="custom-label">Hotel Cost / Person</label>
                            <input type="number" class="form-control custom-input" name="hotel_cost[]" placeholder="Hotel Cost / Person">
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="hotel_person_count" class="custom-label">Hotel Person Count</label>
                            <input type="number" class="form-control custom-input" name="hotel_person_count[]" placeholder="Hotel Person Count">
                        </div>

                        <div class="col-12">
                            <label for="hotel_description" class="custom-label">Description</label>
                            <textarea class="form-control custom-input" name="hotel_description[]" placeholder="Description" rows="5"></textarea>
                        </div>
                    </div>
                `;
                $('#addHotelBtn').before(hotel);
                $('.single-select2').select2();
            });



            // transport add more dynamically
            $('#addTransportBtn').click(function() {
                let transportCount = $('.single_transport').length+1;

                let transportOptions = '';
                let placeOptions = '';
                transports.forEach(transport => {
                    transportOptions += `<option value="${transport.id}" data-name="${transport.name}" data-number="${transport.number}">${transport.name} (${transport.number})</option>`;
                });
                places.forEach(place => {
                    placeOptions += `<option value="${place.id}">${place.name}</option>`;
                });

                let transport = `
                    <hr>
                    <div class="row single_transport" id="transport${transportCount}">
                        <div class="col-12">
                            <div class="box_title">Transport ${transportCount} <i onclick="removeTransport(${transportCount})" class="removeTransport ri-subtract-line"></i></div>
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="transport_title" class="custom-label">Transport Title</label>
                            <input type="text" class="form-control custom-input" name="transport_title[]" placeholder="Transport Title">
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="custom-label">Select Transport</label>
                            <select class="form-select custom-input single-select2" name="transport_type_id[]" id="transport_name_${transportCount}">
                                <option selected disabled>Select Transport</option>
                                ${transportOptions}
                            </select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label class="custom-label">From</label>
                            <select class="form-select custom-input single-select2" name="transport_from[]">
                                <option selected disabled>Select From</option>
                                ${placeOptions}
                            </select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label class="custom-label">To</label>
                            <select class="form-select custom-input single-select2" name="transport_to[]">
                                <option selected disabled>Select To</option>
                                ${placeOptions}
                            </select>
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="" class="custom-label">Seat Number</label>
                            <input type="text" class="form-control custom-input" name="seat_number[]" placeholder="Seat Number" id="seat_number_${transportCount}">
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="transport_cost" class="custom-label">Transport Cost / Person</label>
                            <input type="number" class="form-control custom-input" name="transport_cost[]" placeholder="Transport Cost / Person">
                        </div>

                        <div class="col-xxl-3 col-xl-6 col-12">
                            <label for="transport_person_count" class="custom-label">Transport Person Count</label>
                            <input type="number" class="form-control custom-input" name="transport_person_count[]" placeholder="Transport Person Count">
                        </div>
                        
                        <div class="col-12">
                            <label for="transport_description" class="custom-label">Description</label>
                            <textarea class="form-control custom-input" rows="5" name="transport_description[]" placeholder="Description"></textarea>
                        </div>
                    </div>
                `;

                $('#addTransportBtn').before(transport);
                $('.single-select2').select2();
            });
            
        });