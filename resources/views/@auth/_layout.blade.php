<!DOCTYPE html>
<html lang="en" class="light">
<!-- BEGIN: Head -->
<head>

    <meta charset="utf-8">
    <link href="{{ assets_url('iDoLogin.png') }}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    {{--    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">--}}

    <meta name="author" content="">
    <title>@yield('title')</title>

    <!-- BEGIN: CSS Assets-->
    <link rel="stylesheet" href="{{ assets_url('css/app.css') }}"/>
    <!-- END: CSS Assets-->
</head>
<!-- END: Head -->
<body class="login">
<div class="container sm:px-10">
    <div class="block xl:grid grid-cols-2 gap-4">
        <!-- BEGIN: Info -->
        <div class="hidden xl:flex flex-col min-h-screen">
            <a href="" class="-intro-x flex items-center pt-5">
                <img alt="" style="width:150px;" src="{{url("logo/iDoLogin.png")}}">


                {{--                <span class="text-white text-lg ml-3"> Ldaan </span>--}}
            </a>

            <div class="my-auto">
                <img alt="" class="-intro-x w-1/2 -mt-16" src="{{ assets_url('images/illustration.svg') }}">
                <div class="-intro-x text-white font-medium text-4xl leading-tight mt-10">
                    {{ trans('auth.A_few_more_clicks_to') }}
                    <br>
                    {{ trans('auth.sign_in_to_your_account') }}
                </div>
                <div
                    class="-intro-x mt-5 text-lg text-white text-opacity-70 dark:text-slate-400">{{ trans('auth.Manage_all_your_accounts_in_one_place') }}  </div>
            </div>
        </div>
        <!-- END: Info -->

        <!-- BEGIN: Form -->
        <div class="h-screen xl:h-auto flex py-5 xl:py-0 my-10 xl:my-0">
            <div
                class="my-auto mx-auto xl:ml-20 bg-white dark:bg-darkmode-600 xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none w-full sm:w-3/4 lg:w-2/4 xl:w-auto">
                @yield('content')
            </div>
        </div>
        <!-- END: Form -->
    </div>
</div>

@include('sweetalert::alert', ['cdn' => "https://cdn.jsdelivr.net/npm/sweetalert2@9"])

<!-- BEGIN: JS Assets-->
<script src="{{ assets_url('js/app.js') }}"></script>

<script>
    var isShow = false;
    $(".show-password").on('click', function () {
        if(!isShow){
            $(this).prev('input').attr('type', 'text');
            isShow = true;
        } else {
            $(this).prev('input').attr('type', 'password');
            isShow = false;
        }

    });
</script>
<!-- END: JS Assets-->
</body>
</html>
