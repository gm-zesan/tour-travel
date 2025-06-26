
        function add_fields(){
            var passengerType = $('select[name="passenger_type"]').val();
            var passenger = $('#countGuest').text();
            var service = $('select[name="service_id"]').val();
            var package = $('select[name="package_id"]').val();
            
            if(passengerType == null || service == null || package == null || passenger == 'Add Passenger'){
                swal("Warning", "Please fill all the fields", "warning", {
                    buttons: {
                        confirm: {
                            text: "OK",
                            value: true,
                            visible: true,
                            className: "",
                            closeModal: true
                        }
                    }
                });
                return;
            }else{

                if(localStorage.getItem('arrId') == null){
                    var arrId = [];
                    var id = $('#bookingTbody tr').length + 1;
                }else{
                    var arrId = JSON.parse(localStorage.getItem('arrId'));
                    if(arrId.length == 0 || typeof arrId === 'undefined'){
                        var arrId = [];
                        var id = $('#bookingTbody tr').length + 1;
                    }else{
                        var id = arrId[arrId.length - 1] + 1;
                    }
                }
                arrId.push(id);

                localStorage.setItem('passengerType' + id, passengerType);
                localStorage.setItem('passenger' + id, passenger);
                localStorage.setItem('service' + id, service);
                localStorage.setItem('package' + id, package);
                localStorage.setItem('id', id);
                localStorage.setItem('arrId', JSON.stringify(arrId));

                var html = `
                <tr>
                    <td>${localStorage.getItem('passengerType' + id)}</td>
                    <td>${localStorage.getItem('passenger' + id)}</td>
                    <td>${localStorage.getItem('service' + id)}</td>
                    <td>${localStorage.getItem('package' + id)}</td>
                    <td>
                        <div class="actionBtn">
                            <a type="button" class="deleteRow" onclick="remove_fields(this)">
                                <i class="ri-close-line"></i>
                            </a>
                            <a type="button" class="editRow" onclick="editFields(this)">
                                <i class="ri-edit-line"></i>
                            </a>
                            <a type="button" class="settingRow" onclick="customizeService()">
                                <i class="ri-settings-2-line"></i>
                            </a>
                        </div>
                    </td>
                </tr>`;

                $('#bookingTbody').append(html);
                $('select[name="passenger_type"]').val($('select[name="passenger_type"] option:first-child').val()).trigger('change');
                $('select[name="service_id"]').val($('select[name="service_id"] option:first-child').val()).trigger('change');
                $('select[name="package_id"]').val($('select[name="package_id"] option:first-child').val()).trigger('change');
            }
        }

        function remove_fields(e){
            var rowId = $(e).closest('tr').index();
            var arrId = JSON.parse(localStorage.getItem('arrId'));
            var valueOfIndex = arrId[rowId];

            localStorage.removeItem('passengerType' + valueOfIndex);
            localStorage.removeItem('passenger' + valueOfIndex);
            localStorage.removeItem('service' + valueOfIndex);
            localStorage.removeItem('package' + valueOfIndex);

            $(e).closest('tr').remove();
            localStorage.setItem('id', $('#bookingTbody tr').length);

            arrId = arrId.filter(function(item) {
                return item !== valueOfIndex;
            });
            localStorage.setItem('arrId', JSON.stringify(arrId));
        }

        function editFields(e){
            var rowId = $(e).closest('tr').index();
            var arrId = JSON.parse(localStorage.getItem('arrId'));
            var valueOfIndex = arrId[rowId];

            $('select[name="passenger_type"]').val(localStorage.getItem('passengerType' + valueOfIndex)).trigger('change');
            $('#countGuest').text(localStorage.getItem('passenger' + valueOfIndex));
            $('select[name="service_id"]').val(localStorage.getItem('service' + valueOfIndex)).trigger('change');
            $('select[name="package_id"]').val(localStorage.getItem('package' + valueOfIndex)).trigger('change');

            $('input[name="editId"]').val(valueOfIndex);

            $("#addPassengerToList").addClass('d-none');
            $("#updatePassengerToList").removeClass('d-none');
        }

        function update_fields(){
            var editId = $('input[name="editId"]').val();
            var arrId = JSON.parse(localStorage.getItem('arrId'));
            var editIndex = arrId.indexOf(parseInt(editId));
            var passengerType = $('select[name="passenger_type"]').val();
            var passenger = $('#countGuest').text();
            var service = $('select[name="service_id"]').val();
            var package = $('select[name="package_id"]').val();

            if(passengerType == null || service == null || package == null || passenger == 'Add Passenger'){
                swal("Warning", "Please fill all the fields", "warning", {
                    buttons: {
                        confirm: {
                            text: "OK",
                            value: true,
                            visible: true,
                            className: "",
                            closeModal: true
                        }
                    }
                });
                return;
            }else{
                localStorage.setItem('passengerType' + editId, passengerType);
                localStorage.setItem('passenger' + editId, passenger);
                localStorage.setItem('service' + editId, service);
                localStorage.setItem('package' + editId, package);

                var html = `
                <tr>
                    <td>${localStorage.getItem('passengerType' + editId)}</td>
                    <td>${localStorage.getItem('passenger' + editId)}</td>
                    <td>${localStorage.getItem('service' + editId)}</td>
                    <td>${localStorage.getItem('package' + editId)}</td>
                    <td>
                        <div class="actionBtn">
                            <a type="button" class="deleteRow" onclick="remove_fields(this)">
                                <i class="ri-close-line"></i>
                            </a>
                            <a type="button" class="editRow" onclick="editFields(this)">
                                <i class="ri-edit-line"></i>
                            </a>
                            <a type="button" class="settingRow" onclick="customizeService()">
                                <i class="ri-settings-2-line"></i>
                            </a>
                        </div>
                    </td>
                </tr>`;

                $('#bookingTbody tr').eq(editIndex).replaceWith(html);
                $('select[name="passenger_type"]').val($('select[name="passenger_type"] option:first-child').val()).trigger('change');
                $('select[name="service_id"]').val($('select[name="service_id"] option:first-child').val()).trigger('change');
                $('select[name="package_id"]').val($('select[name="package_id"] option:first-child').val()).trigger('change');

                $('input[name="editId"]').val('');
                $("#addPassengerToList").removeClass('d-none');
                $("#updatePassengerToList").addClass('d-none');
            }
        }

        function customizeService(){
            $("#customService").removeClass('d-none');
        }

        $(document).ready(function() {
            if(localStorage.getItem('arrId') != null){
                var arrId = JSON.parse(localStorage.getItem('arrId'));
                if(arrId.length > 0 && typeof arrId !== 'undefined'){
                    for (let i = 0; i < arrId.length; i++) {
                        var html = `
                        <tr>
                            <td>${localStorage.getItem('passengerType' + arrId[i])}</td>
                            <td>${localStorage.getItem('passenger' + arrId[i])}</td>
                            <td>${localStorage.getItem('service' + arrId[i])}</td>
                            <td>${localStorage.getItem('package' + arrId[i])}</td>
                            <td>
                                <div class="actionBtn">
                                    <a type="button" class="deleteRow" onclick="remove_fields(this)">
                                        <i class="ri-close-line"></i>
                                    </a>
                                    <a type="button" class="editRow" onclick="editFields(this)">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <a type="button" class="settingRow" onclick="customizeService()">
                                        <i class="ri-settings-2-line"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>`;
                        $('#bookingTbody').append(html);
                    }
                }
            }

            




            function reinitializeSelect2() {
                $('.modal-single-select2').select2({
                    dropdownParent: $('#addPassenger')
                });
            }

            

            //===========================================================//
            //============== reset all the tabs and tab-panes ===========//
            //===========================================================//

            $('select[name="passenger_type"]').on('change', function() {
                $('#myTab li:not(:first)').remove();
                $('#myTabContent .tab-pane:not(:first)').remove();
                $('#myTab li:first-child button').addClass('active');
                $('#myTabContent .tab-pane:first-child').addClass('show active');
                $('#countGuest').text("Add Passenger");
                $('#myTabContent .tab-pane:first-child select').val('').trigger('change');
            });

            

            //===========================================================//
            //============== Select Passenger type first=================//
            //===========================================================//

            $("#addPassengerModal").on('click', function() {
                var passengerType = $('select[name="passenger_type"]').val();
                if(!passengerType){
                    swal("Warning", "Please select passenger type first", "warning", {
                        buttons: {
                            confirm: {
                                text: "OK",
                                value: true,
                                visible: true,
                                className: "",
                                closeModal: true
                            }
                        }
                    });
                    return;
                }else{
                    $('#addPassenger').modal('show');
                }
            });


            //===========================================================//
            //============== Create New Tab And Tab content==============//
            //===========================================================//

            $('#createNewTab').on('click', function() {
                var passengerType = $('select[name="passenger_type"]').val();

                if (passengerType == 'Single') {
                    var guestCount = $('#myTab li').length;
                    $("#countGuest").text("Total " + guestCount + " Guest");
                    swal("Warning", "You can't add more than one passenger for single type", "warning", {
                        buttons: {
                            confirm: {
                                text: "OK",
                                value: true,
                                visible: true,
                                className: "",
                                closeModal: true
                            }
                        }
                    });
                    return;
                } else {
                    if ($("select[name='passenger[]']").last().val() === null) {
                        swal("Warning", "Please select passenger first", "warning", {
                            buttons: {
                                confirm: {
                                    text: "OK",
                                    value: true,
                                    visible: true,
                                    className: "",
                                    closeModal: true
                                }
                            }
                        });
                        return;
                    } else {
                        var id = $('#myTab li').length + 1;
                        var tabId = 'passenger-' + id;
                        $('#myTab li button').removeClass('active');
                        $('#myTabContent .tab-pane').removeClass('active show');

                        var tabHtml = `<li class="nav-item" role="presentation">
                            <button class="nav-link active" id="${tabId}-tab" data-bs-toggle="tab" data-bs-target="#${tabId}" type="button" role="tab" aria-controls="${tabId}" aria-selected="true">
                                <span class="icon"><i class="ri-riding-line"></i></span>Passenger - ${id}
                            </button>
                        </li>`;

                        $('#myTab').append(tabHtml);

                        var tabContentHtml = `<div class="tab-pane fade show active" id="${tabId}" role="tabpanel" aria-labelledby="${tabId}-tab" tabindex="0">
                            <div class="row my-4">
                                <div class="col-md-6">
                                    <label for="passenger" class="custom-label mb-1">Select Passenger form Existing</label>
                                    <select class="form-select form-control modal-single-select2" name="passenger[]">
                                        <option value="" selected disabled>Select Passenger</option>
                                        <option value="Hojaifa Islam">Hojaifa Islam</option>
                                        <option value="Zesan">Zesan</option>
                                        <option value="Belal Ahamed">Belal Ahamed</option>
                                        <option value="Ismail Hossain">Ismail Hossain</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="passenger" class="custom-label mb-1">Select Client As passenger</label>
                                    <select class="form-select form-control modal-single-select2">
                                        <option value="" selected disabled>Select CLient</option>
                                        <option value="Bitscol">Bitscol</option>
                                        <option value="Belal Ahamed">Belal Ahamed</option>
                                        <option value="Alamgir kabir">Alamgir kabir</option>
                                        <option value="Nahid Mostofa">Nahid Mostofa</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <div class="row details">
                                <p class="box-title">General Information</p>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>Passenger Name : </strong>
                                    <p>...</p>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>Email : </strong>
                                    <p>...</p>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>Phone : </strong>
                                    <p>...</p>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>National Id : </strong>
                                    <p>...</p>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>Gender : </strong>
                                    <p>...</p>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                    <strong>Address : </strong>
                                    <p>...</p>
                                </div>
                            </div>
                        </div>`;

                        $('#myTabContent').append(tabContentHtml);
                        reinitializeSelect2();
                    }
                }
            });



            //================================================================//
            //========= Close modal with get the passengers value ============//
            //================================================================//

            $('.modalBtn').on('click', function() {
                var passengerArray = [];
                $('select[name="passenger[]"]').each(function() {
                    var value = $(this).val();
                    if (value !== null && value !== '') {
                        passengerArray.push(value);
                    }
                });
                if(passengerArray.length == 0){
                    $("#countGuest").text("Add Passenger");
                }else{
                    var passenger = passengerArray.join(', ');
                    $("#countGuest").text(passenger);
                }
                $('#addPassenger').modal('hide');
            });



            //===========================================================//
            //============== Remove Recent Tabs=================//
            //===========================================================//

            $('#removeRecentTab').on('click', function() {
                if ($('#myTab li').length > 1) {
                    $('#myTab li:last-child').remove();
                    $('#myTabContent .tab-pane:last-child').remove();


                    $('#myTab li:last-child button').addClass('active');
                    $('#myTabContent div:last-child').addClass('active show');
                } else {
                    swal("Warning", "You can't delete the last tab", "warning", {
                        buttons: {
                            confirm: {
                                text: "OK",
                                value: true,
                                visible: true,
                                className: "",
                                closeModal: true
                            }
                        }
                    });
                }
            });
            
            reinitializeSelect2();
        
    
            //===========================================================//
            //============== check and uncheck all services==============//
            //===========================================================//
        
            // Master checkbox to check/uncheck all
            $('#check-all-services').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('.service-checkbox').prop('checked', isChecked);

                // Update the count of checked checkboxes
                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);
            });

            // Ensure "Check All" reflects the state of individual checkboxes
            $('.service-checkbox').on('change', function() {
                var allChecked = $('.service-checkbox:checked').length === $('.service-checkbox').length;
                $('#check-all-services').prop('checked', allChecked);

                // Update the count of checked checkboxes
                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);

            });
        });
