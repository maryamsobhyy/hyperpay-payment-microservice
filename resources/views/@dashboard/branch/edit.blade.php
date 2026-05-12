@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('branch.title') }}
@endsection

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
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('branch.index') }}">{{ trans('general.Branches') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Edit') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('branch.Edit_branch') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('branch.update', [$branch['data']['branch']->uuid]) }}" method="post"
                              enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            @include('@dashboard.branch.form')

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i data-lucide="save"
                                                                                 class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}
                                </button>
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
        function getAreas() {


            let selectedVal = $('#branch_city :selected').val();


            let CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                type: 'post',
                url: '{{route('branch-get-areas')}}',

                data: {
                    "_token": "{{ csrf_token() }}",
                    city_id: selectedVal,

                },

                success: function (data) {

                    // return console.log(data, data.areas);
                    $("#branch_areas").html(data.areas);
                    $('[data-toggle="select2"]').select2();


                },

                error: function (jqXhr, json, errorThrown) {
                    // $('.store_product').prop('disabled', false);
                    var errors = jqXhr.responseJSON;
                    swal({text: errors, icon: "error"})
                }
            });
        }
    </script>
    <script defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBIUqbED9FF2eD7MmXRMWMSgEJrIufjXls&callback=initMap">
    </script>

    <script type="text/javascript">

        //Set up some of our variables.
        var map; //Will contain map object.
        var marker = false;  ////Has the user plotted their location marker?

        //Function called to initialize / create the map.
        //This is called when the page has loaded.
        function initMap() {

            //The center location of our map.
            var centerOfMap = new google.maps.LatLng($("#lat").val(), $("#long").val());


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

@endsection
