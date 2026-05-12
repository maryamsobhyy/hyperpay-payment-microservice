@extends('@dashboard._layouts.master')

@section('title') {{  "employee"}}@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
@endsection

@section('head')

@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('employee.index') }}">{{ trans('general.Users') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
{{--{{dd($employee)}}--}}
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('employee.Edit_employee') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('employee.update', [$employee['data']['employee']->uuid]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="flex flex-ar-reverse" style="justify-content: space-between">
                                <div class="col-12 col-lg-3">
                                    <div class="border-2 border-dashed shadow-sm border-slate-200/60 dark:border-darkmode-400 rounded-md p-5">
                                        <div class="h-40 relative image-fit cursor-pointer zoom-in mx-auto">
                                            <img id="output" class="rounded-md" alt=""
                                                 src="{{ isset($employee['data']) ? $employee['data']['employee']->image : assets_url('images/default.png') }}">
                                        </div>
                                        <div class="mx-auto cursor-pointer relative mt-5">
                                            <button type="button" class="btn btn-primary w-full">{{ trans('general.Change Photo') }}</button>
                                            <input type="file" id="inpFile" onchange="loadFile(event)" name="image"
                                                   class="w-full h-full top-0 left-0 absolute opacity-0">
                                        </div>
                                    </div>
                                </div>

                                <div style="width: 75%">

                                    <div class="grid grid-cols-12 gap-4">

                                        <div class="col-span-4">
                                            <label for="type" class="form-label">{{ trans('employee.type') }}</label>
                                            <select name="type"
                                                    class="tom-select w-full form-control @error('type') border-danger @enderror" required
                                                    id="type">
                                                @foreach($types as $role)
                                                    <option value="{{ $role }}">{{ $role }}</option>
                                                @endforeach
                                            </select>
                                            @error('types')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="job_title_id" class="form-label">{{ trans('employee.job_title') }}</label>
                                            <select name="job_title_id"
                                                    class="tom-select w-full form-control @error('job_title_id') border-danger @enderror" required
                                                    id="job_title_id">
                                                @foreach(lookups('job_titles') as $job_title)
                                                    <option {{ isset($employee) && $employee['data']['employee']->job_title_id == $job_title->id ? 'selected' : '' }} value="{{ $job_title->id }}">{{ getTrans($job_title->name , lang()) }}</option>
                                                @endforeach
                                            </select>
                                            @error('job_title_id')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="name" class="form-label">{{ trans('employee.name') }}</label>
                                            <input id="name" name="name" type="text"
                                                   class="form-control @error('name') border-danger @enderror"
                                                   placeholder="{{ trans('employee.enter_name') }}"
                                                   value="{{ old('name', isset($employee) ? $employee['data']['employee']->name : '') }}" required>
                                            @error('name')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="email" class="form-label">{{ trans('employee.email') }}</label>
                                            <input id="email" name="email" type="email"
                                                   class="form-control @error('email') border-danger @enderror"
                                                   placeholder="{{ trans('employee.enter_email') }}"
                                                   value="{{ old('email', isset($employee) ? $employee['data']['employee']->email : '') }}" required>
                                            @error('email')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="password" class="form-label">{{ trans('employee.password') }}</label>
                                            <input id="password" name="password" type="password"
                                                   class="form-control @error('password') border-danger @enderror"
                                                   placeholder="{{ trans('employee.enter_password') }}" value="">
                                            @error('password')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="phone" class="form-label">{{ trans('employee.phone') }}</label>
                                            <input id="phone" name="phone" type="text" class="form-control @error('phone') border-danger @enderror"
                                                   placeholder="{{ trans('employee.enter_phone') }}"
                                                   value="{{ old('phone', isset($employee) ? $employee['data']['employee']->phone : '') }}" required>
                                            @error('phone')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="is_active" class="form-label">{{ trans('employee.emloyee_status') }}</label>
                                            <div class="mt-2">
                                                <div class="form-check form-switch">
                                                    <input id="is_active" name="is_active" checked class="form-check-input" value="1"
                                                           type="checkbox">
                                                    <label class="form-check-label" for="is_active">{{ trans('general.active') }}</label>
                                                </div>
                                            </div>
                                            @error('is_active')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-4">
                                            <label for="remotely" class="form-label">{{ trans('employee.remotelyStatus') }}</label>
                                            <div class="mt-2">
                                                <select class="form-control" name="remotely" id="remotely" required>
                                                    <option {{ isset($employee) && $employee['data']['employee']->remotely == 1 ? 'selected' : '' }} value="1">{{ trans('employee.Remotely') }}</option>
                                                    <option {{ isset($employee) && $employee['data']['employee']->remotely == 0 ? 'selected' : '' }} value="0">{{ trans('employee.OnSite') }}</option>
                                                    <option {{ isset($employee) && $employee['data']['employee']->remotely == 2 ? 'selected' : '' }} value="2">{{ trans('employee.mission') }}</option>
                                                </select>
                                            </div>
                                            @error('remotely')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Latitude and Longitude Inputs -->
                                        <div class="latLong col-span-6">
                                            <label class="form-label" for="lat">{{ trans('location.Latitude') }}
                                                <!-- Button trigger modal -->
                                                <a href="#" data-tw-toggle="modal" data-tw-target="#medium-modal-size-preview">{{ trans('general.Show map') }}</a>
                                            </label>
                                            <input class="form-control @error('lat') border-danger @enderror" id="lat" type="text" name="lat"
                                                   placeholder="{{ trans('general.enter') }} {{ trans('branch.lat') }}" value="{{ isset($employee) ? $employee['data']['employee']->lat : '' }}">
                                            @error('lat')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="latLong col-span-6">
                                            <label class="form-label" for="long">{{ trans('location.longitude') }}</label>
                                            <input class="form-control @error('long') border-danger @enderror" id="long" type="text" name="lng"
                                                   placeholder="{{ trans('general.enter') }} {{ trans('branch.long') }}" value="{{ isset($employee) ? $employee['data']['employee']->lng : '' }}">
                                            @error('lng')
                                            <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal for Map -->
                            <div id="medium-modal-size-preview" class="modal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ trans('general.selectLocation') }}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="map" style="min-height: 300px"></div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" class="form-control" onkeydown="handleKeyPress(event)" id="address"
                                                       placeholder="{{ trans('admin.enterYourAddress') }}">
                                            </div>
                                        </div>
                                        <div class="modal-footer" style="direction: ltr;">
                                            <button type="button" class="btn btn-secondary" data-tw-dismiss="modal">{{ trans('general.close') }}</button>
                                            <button type="button" class="btn btn-success" onclick="navigateToCurrentLocation()">{{ trans('admin.useMyLocation') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END: Input -->
        </div>
    </div>

@endsection

@section('scripts')
    <script>

        // Function to load and preview the image file
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };

        // Function to unload the image file
        var unLoadFile = function(event) {
            let inpFile = $('#inpFile');
            var output = document.getElementById('output');
            output.src = '';
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
                inpFile.attr('value', "");
            }
        };

        // Show or hide latLong fields based on remote status
        $("#remotely").change(function(){
            $(this).find("option:selected").each(function() {
                if($(this).attr("value") == 2){
                    $('.latLong').css('display','block');
                } else {
                    $('.latLong').css('display','none');
                }
            });
        });




        var map; //Will contain map object.
        var marker = false;  ////Has the user plotted their location marker?

        //Function called to initialize / create the map.
        //This is called when the page has loaded.
        function initMap() {

            //The center location of our map.
            var centerOfMap = new google.maps.LatLng(24.68731563631883, 46.719044971885445);


            //Map options.
            var options = {
                center: centerOfMap, //Set center.
                zoom: 7 //The zoom value.
            };

            //Create the map object.
            map = new google.maps.Map(document.getElementById('map'), options);

            //Listen for any clicks on the map.
            google.maps.event.addListener(map, 'click', function (event) {
                //Get the location that the user clicked.
                var clickedLocation = event.latLng;
                //If the marker hasn't been added.
                if (marker === false) {
                    //Create the marker.
                    marker = new google.maps.Marker({
                        position: clickedLocation,
                        map: map,
                        draggable: true //make it draggable
                    });
                    //Listen for drag events!
                    google.maps.event.addListener(marker, 'dragend', function (event) {
                        markerLocation();
                    });
                } else {
                    //Marker has already been added, so just change its location.
                    marker.setPosition(clickedLocation);
                }
                //Get the marker's location.
                markerLocation();
            });
        }


        function navigateToCurrentLocation() {
            if (marker !== false) {
                marker.setMap(null);
            }
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    const map = new google.maps.Map(document.getElementById('map'), {
                        center: {lat: latitude, lng: longitude},
                        zoom: 12
                    });

                    marker = new google.maps.Marker({
                        position: {lat: latitude, lng: longitude},
                        map: map,
                        draggable: true //make it draggable
                    });

                    markerLocation();



                    if (marker || marker === false) {
                        // if (marker !== false) {
                        //     marker.setMap(null);
                        // }

                        google.maps.event.addListener(map, 'click', function (event) {
                            //Get the location that the user clicked.
                            var clickedLocation = event.latLng;
                            //If the marker hasn't been added.
                            if (marker !== false) {
                                marker.setMap(null);
                            }
                            marker = new google.maps.Marker({
                                position: clickedLocation,
                                map: map,
                                draggable: true //make it draggable
                            });


                            //Listen for drag events!
                            google.maps.event.addListener(marker, 'dragend', function (event) {

                                markerLocation();
                            });
                            //Get the marker's location.
                            markerLocation();
                        });
                    }


                }, function (error) {
                    alert('Error getting your location: ' + error.message);
                });
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        }

        function navigateToAddressLocation() {
            if (marker !== false) {
                marker.setMap(null);
            }
            const geocoder = new google.maps.Geocoder();
            const address = $("#address").val();

            geocoder.geocode({'address': address}, function (results, status) {
                if (status === 'OK' && results[0]) {
                    const location = results[0].geometry.location;
                    const map = new google.maps.Map(document.getElementById('map'), {
                        center: location,
                        zoom: 12
                    });
                    console.log(location);

                    marker = new google.maps.Marker({
                        position: location,
                        map: map,
                        draggable: true //make it draggable
                    });

                    markerLocation();

                    if (marker || marker === false) {
                        // if (marker !== false) {
                        //     marker.setMap(null);
                        // }


                        google.maps.event.addListener(map, 'click', function (event) {
                            //Get the location that the user clicked.
                            var clickedLocation = event.latLng;
                            //If the marker hasn't been added.

                            if (marker !== false) {
                                marker.setMap(null);
                            }
                            marker = new google.maps.Marker({
                                position: clickedLocation,
                                map: map,
                                draggable: true //make it draggable
                            });


                            //Listen for drag events!
                            google.maps.event.addListener(marker, 'dragend', function (event) {

                                markerLocation();
                            });
                            //Get the marker's location.
                            markerLocation();
                        });
                    }


                } else {
                    alert('Geocode was not successful for the following reason: ' + status);
                }
            });
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                navigateToAddressLocation();
                event.preventDefault(); // Prevent the default form submission behavior
            }
        }

        //This function will get the marker's current location and then add the lat/long
        //values to our textfields so that we can save the location.
        function markerLocation() {
            //Get location.
            var currentLocation = marker.getPosition();
            //Add lat and lng values to a field that we can save.
            document.getElementById('lat').value = currentLocation.lat(); //latitude
            document.getElementById('long').value = currentLocation.lng(); //longitude
        }
    </script>

    <!-- Load the Google Maps API asynchronously with the callback to initMap -->
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBIUqbED9FF2eD7MmXRMWMSgEJrIufjXls&callback=initMap"></script>
@endsection

