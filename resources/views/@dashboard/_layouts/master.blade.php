<!DOCTYPE html>
<html dir="{{app()->getLocale() == 'ar'?'rtl':'ltr'}}" lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      class="light {{session()->get('dark')}} @if(session()->has('dark') && session()->get('dark') == "dark" ) dark @endif">
<!-- BEGIN: Head -->
<head>
    <meta charset="utf-8">
    <link href="{{ assets_url('iDoLogin.png') }}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
{{--    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">--}}

    @yield("meta")

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ assets_url('css/app.css') }}"/>
    <link rel="stylesheet" href="{{ assets_url('css/bootstrap-grid.css') }}"/>
    <link rel="stylesheet" href="{{ assets_url('css/custom_style.css') }}"/>


    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    {{-- Preloader--}}
    <link rel="stylesheet" type="text/css" href="{{ assets_url('css/preloader.css') }}">
    <style>.preloader {
            display: none;
        }</style>
{{--    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>--}}

{{--    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>--}}
    @yield('head')
</head>
<!-- END: Head -->
<body class="py-5">

<div class="preloader">
    <div class="preloader-container">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</div>
{{--{{dd(session()->has('dark'), session()->get('dark'))}}--}}
<!-- BEGIN: Mobile Menu -->
<div class="mobile-menu md:hidden">
    <div class="mobile-menu-bar">
        <a href="" class="flex mr-auto">
            <img alt="" class='logo-res' style="width:100px;" src="{{ url('logo/iDoLogin.png') }}">
        </a>
        <a href="javascript:;" class="mobile-menu-toggler"> <i data-lucide="bar-chart-2"
                                                               class="w-8 h-8 text-white transform -rotate-90"></i> </a>
    </div>
    <div class="scrollable">
        <a href="javascript:;" class="mobile-menu-toggler"> <i data-lucide="x-circle"
                                                               class="w-8 h-8 text-white transform -rotate-90"></i> </a>
        @include('@dashboard._layouts.sidebar-mobile')
    </div>
</div>
<!-- END: Mobile Menu -->


<div class="flex mt-[4.7rem] md:mt-0">

    <!-- BEGIN: Side Menu -->
    <nav class="side-nav">
        <a href="" class="intro-x flex items-center pl-5 pt-4">
            <img alt="" style="width:160px" src="{{ url('logo/iDoLogin.png') }}">
            {{--            <span class="hidden xl:block text-white text-lg ml-3"> Ldaan </span>--}}
        </a>
        <div class="side-nav__devider my-6"></div>
        @include('@dashboard._layouts.sidebar-desktop')
    </nav>
    <!-- END: Side Menu -->

    <!-- BEGIN: Content -->
    <div class="content">
        <div class="top-bar">

            @yield('breadcrumb')

            <!-- BEGIN: Dark -->
            <div class="intro-x dropdown mr-auto">
                <div class="form-check form-switch d-none">
                    <input id="darkMode" class="form-check-input" type="checkbox">
                    <label class="form-check-label" for="darkMode"><i data-lucide="moon"></i></label>
                </div>
            </div>
            <!-- END: Dark -->

            {{--            <!-- BEGIN: Search -->--}}
            {{--            <div class="intro-x relative mr-3">--}}
            {{--                <div class="search hidden sm:block">--}}
            {{--                    <input type="text" class="search__input form-control border-transparent" placeholder="{{trans('general.Search')}}...">--}}
            {{--                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"--}}
            {{--                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"--}}
            {{--                         icon-name="search" data-lucide="search"--}}
            {{--                         class="lucide lucide-search search__icon dark:text-slate-500">--}}
            {{--                        <circle cx="11" cy="11" r="8"></circle>--}}
            {{--                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>--}}
            {{--                    </svg>--}}
            {{--                </div>--}}
            {{--            </div>--}}
            {{--            <!-- END: Search -->--}}

            <!-- BEGIN: Language -->
            <div class="intro-x dropdown">
                <div class="dropdown-toggle cursor-pointer" role="button" aria-expanded="false"
                     data-tw-toggle="dropdown">
                    @if(app()->getLocale() != 'en')
                        <a href="{{ route('language', ['language'=>'en']) }}">
                            <i data-lucide="globe"></i>
                        </a>
                    @else
                        <a href="{{ route('language', ['language'=>'ar']) }}">
                            <i data-lucide="globe"></i>
                        </a>
                    @endif
                </div>

                <div class="dropdown-menu">
                    <ul class="dropdown-content bg-auto">
                        {{--                        @foreach(langs() as $lang)--}}
                        {{--                            <li class="p-2">--}}
                        {{--                                <a href="{{ route('language', [$lang]) }}" class="font-medium">{{ str_well($lang) }}</a>--}}
                        {{--                            </li>--}}
                        {{--                        @endforeach--}}
                    </ul>
                </div>
            </div>
            <!-- END: Language -->

            <!-- BEGIN: Notifications -->
            <div class="intro-x dropdown">


                <div
                    class="dropdown-toggle notification @if(count(recentNotifications()) > 0) notification--bullet   @endif cursor-pointer"
                    role="button"
                    aria-expanded="false" data-tw-toggle="dropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         icon-name="bell" data-lucide="bell"
                         class="lucide lucide-bell notification__icon dark:text-slate-500">
                        <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 01-3.46 0"></path>
                    </svg>
                </div>
                <div class="notification-content pt-2 dropdown-menu">
                    <div class="notification-content__box dropdown-content">
                        <div class="notification-content__title">{{trans('master.notifications')}}</div>

                        @foreach(recentNotifications() as $item)
                            <div class="cursor-pointer relative flex items-center mb-2 mt-2">


                                <div class="w-12 h-12 flex-none image-fit mr-1">
                                    <img alt="" class="rounded-full" src="{{ assets_url('images/profile-13.jpg') }}">
                                    <div
                                        class="w-3 h-3 bg-success absolute right-0 bottom-0 rounded-full border-2 border-white dark:border-darkmode-600"></div>
                                </div>
                                <a href="{{route('notification.go.to.link', $item['notification']->id)}}">
                                    <div class="ml-2 overflow-hidden">

                                        <div class="flex items-center">
                                            <span
                                                class="font-medium truncate mr-5">{{getTrans($item['title'],'ar')}}</span>
                                            <div
                                                class="text-xs text-slate-400 ml-auto whitespace-nowrap">{{$item['notification']->created_at->diffForHumans()}}</div>
                                        </div>
                                        <div
                                            class="w-full truncate text-slate-500 mt-0.5">{{getTrans($item['content'],'ar')}}
                                        </div>

                                    </div>
                                </a>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- END: Notifications -->

            <!-- BEGIN: Account Menu -->
            <div class="intro-x dropdown user">
                <div class="dropdown-toggle w-8 h-8 rounded-full overflow-hidden shadow-lg image-fit zoom-in"
                     role="button" aria-expanded="false" data-tw-toggle="dropdown">
                    <img alt="" src="{{ get_user_avatar(auth()->user()) }}">
                </div>
                <div class="dropdown-menu">
                    <ul class="dropdown-content bg-primary text-white">
                        <li class="p-2">
                            <div class="font-medium">{{ auth()->user()->name }}</div>
                            {{--                            <div class="text-xs text-white/70 mt-0.5 dark:text-slate-500">Backend Engineer</div>--}}
                        </li>
                        <li>
                            <hr class="dropdown-divider border-white/[0.08]">
                        </li>
                        <li>
                            <a href="{{ route('user.show', [auth()->user()->uuid]) }}"
                               class="dropdown-item hover:bg-white/5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                     stroke-linejoin="round"
                                     icon-name="user" data-lucide="user" class="lucide lucide-user w-4 h-4 mr-2">
                                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                {{trans('master.profile')}}
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider border-white/[0.08]">
                        </li>
                        <li>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="dropdown-item hover:bg-white/5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                     stroke-linejoin="round"
                                     icon-name="toggle-right" data-lucide="toggle-right"
                                     class="lucide lucide-toggle-right w-4 h-4 mr-2">
                                    <rect x="1" y="5" width="22" height="14" rx="7" ry="7"></rect>
                                    <circle cx="16" cy="12" r="3"></circle>
                                </svg>
                                {{trans('master.logout')}}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- END: Account Menu -->
        </div>

        @yield('content')
    </div>
    <!-- END: Content -->
</div>

<!-- Modals -->
@include('@dashboard._modals.confirm_delete')
@include('sweetalert::alert', ['cdn' => "https://cdn.jsdelivr.net/npm/sweetalert2@9"])
{{----}}
{{--@include('sweetalert::alert')--}}


<!-- BEGIN: JS Assets-->
<script
    src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
{{--<script src="https://maps.googleapis.com/maps/api/js?key=["your-google-map-api"]&libraries=places"></script>--}}
<script src="{{ assets_url('js/app.js') }}"></script>


<!-- END: JS Assets-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
@yield('scripts')
{{--<script src="https://code.jquery.com/jquery-3.5.1.js"></script>--}}


<script>
    // window.addEventListener("load", document.querySelector(".preloader").style.display = "none");
    // $('#darkMode').val(this.checked);

    $(document).ready(function () {
        // Triggered when file input changes
        $("#imageInput").change(function () {
            // Get the selected file
            var file = this.files[0];

            // Check if a file is selected
            if (file) {
                // Create a FileReader to read and display the image
                var reader = new FileReader();

                reader.onload = function (e) {
                    // Remove the old preview
                    $("#imagePreviewContainer").empty();

                    // Append the new preview
                    $("#imagePreviewContainer").append('<img src="' + e.target.result + '" class="img-thumbnail" alt="Preview" style="width: 250px ; height: 200px">');
                };

                // Read the file as a data URL
                reader.readAsDataURL(file);
            }
        });
    });


    $('#darkMode').on('change', function () {

        if (this.checked) {

            $('html').addClass('dark');
            $('html').removeClass('light');
            var id = 'dark';
            $.ajax({
                type: 'GET',
                url: `{{route('admin.changeMode')}}`,
                data: {
                    'mode': id,
                    "_token": "{{ csrf_token() }}",
                }
            });


        } else {
            $('html').addClass('light');
            $('html').removeClass('dark');
            var id = 'light';
            $.ajax({
                type: 'GET',
                url: `{{route('admin.changeMode')}}`,
                data: {
                    'mode': id,
                    "_token": "{{ csrf_token() }}",
                }
            });
        }
    });
    $(document).ready(function () {


        // $(document).on('click', '.preloader_link', function () {
        //     $('.preloader').css('display', 'block');
        // });


        // Delete items
        $(document).on('click', ".confirm-delete", function (e) {
            e.preventDefault();
            var link = $(this).attr('href');
            console.log(link)
            $('#confirm-delete-form').attr('action', link);

            const myModal = tailwind.Modal.getOrCreateInstance(document.querySelector("#confirm_delete_modal"));
            myModal.show();
        });
    })
    ;
</script>

</body>
</html>
