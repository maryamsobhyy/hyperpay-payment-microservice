<!DOCTYPE html>
<html dir="{{app()->getLocale() == 'ar' ? "rtl" : 'ltr'}}" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Ido app">
    <meta name="robots" content="index">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Open Graph Tags (for Social Media) -->
    <meta property="og:title" content="IDO">

    <!-- Twitter Card Tags (for Twitter) -->
    <meta name="twitter:card" content="IDO">

    <!-- Hreflang Tags (for Multilingual Websites) -->

    <title>Ido</title>
    <link rel="icon" type="image/x-icon" href="{{assets_web('img/logo.svg')}}">

    <link rel="stylesheet" href="{{assets_web('css/bootstrap.min.css')}}">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{assets_web('css/sass/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
<!--  -->
<div class="nave-responsive">
    <a href="{{route('home')}}" class="">
        <img src="{{assets_web('img/logo.svg')}}" alt="">
    </a>
    <div class="bar">
        <i class="fas fa-bars"></i>
    </div>
</div>
<!--  -->
<!-- start header  -->
<header>
    <div class="nav-cont">
        <div class="container">
            <nav>
                <a href="{{route('home')}}" class="logo">
                    <img src="{{assets_web('img/logo.svg')}}" alt="">
                </a>
                <ul>
                    <li><a href="{{route('home')}}">{{trans('landing.Home')}}</a></li>
                    <li>
                        <a href="#discover">
                            {{trans('landing.About')}}
                        </a>
                    </li>
                    <li><a href="{{route('terms')}}">{{trans('landing.TermsAndConditions')}}</a></li>
                    <li><a href="#downloadApp">{{trans('landing.DownloadApp')}}</a></li>
                </ul>


                <div class="switch-lang">
                    @if(app()->getLocale() == 'en')
                        <a href="{{ route('language', ['language'=>'ar']) }}">
                            <img src="{{assets_web('img/ar.svg')}}" alt="">
                            <span>اللغة العربية</span>
                        </a>
                    @else
                        <a href="{{ route('language', ['language'=>'en']) }}">
                            <img src="{{assets_web('logo/america.png')}}" alt="">
                            <span>English</span>
                        </a>

                    @endif
                </div>
            </nav>
        </div>
    </div>


</header>
<!-- end header  -->
<!--  -->
@include('sweetalert::alert')

@yield('content')
<!-- footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-4">
                <div class="logo-footer">
                    <a href=""><img src="{{assets_web('img/logo-black.svg')}}" alt=""></a>
                    <p>
                        {{trans('landing.FooterArticle')}}
                    </p>
                    <ul class="links-soc">
                        <li><a href=""><img src="{{assets_web('img/fb.png')}}" alt=""></a></li>
                        <li><a href=""><img src="{{assets_web('img/x.png')}}" alt=""></a></li>
                        <li><a href=""><img src="{{assets_web('img/link.png')}}" alt=""></a></li>
                        <li><a href=""><img src="{{assets_web('img/insta.png')}}" alt=""></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-2">
                <div class="links">
                    <h3>{{trans('landing.ImportantLinks')}}</h3>
                    <ul>
                        <li><a href="">{{trans('landing.TermsAndConditions')}}</a></li>
                        <li><a href="">{{trans('landing.DownloadApp')}}</a></li>
                        <li><a href="">{{trans('landing.About')}}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <div class="links">
                    <h3>{{trans('landing.ContactUs')}}</h3>
                    <ul class="links-list">
                        <li><img src="{{assets_web('img/location.svg')}}" alt="">
                            <span>{{trans('landing.Address')}}</span></li>
                        <li><img src="{{assets_web('img/call.svg')}}" alt="">
                            <span>{{trans('landing.Phone')}}</span></li>
                        <li>
                            <img src="{{assets_web('img/sms.svg')}}" alt="">
                            <span>{{trans('landing.email')}}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <div class="links">
                    <h3> {{trans('landing.DownloadApp')}} </h3>
                    <div class="foot-down">
                        <a href=""><img src="{{assets_web('img/apple.svg')}}" alt=""></a>
                        <a href=""><img src="{{assets_web('img/google.svg')}}" alt=""></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="copy">
        <h6>{{trans('landing.allRightReserved')}}</h6>
    </div>
</footer>
<!-- footer -->

<script src="{{assets_web('js/jquery-3.2.1.min.js')}}"></script>
<script src="{{assets_web('js/poper.min.js')}}"></script>
<script src="{{assets_web('js/bootstrap.min.js')}}"></script>
<script src="{{assets_web('js/owl.carousel.js')}}"></script>
<script src="{{assets_web('js/main.js')}}"></script>

</body>

</html>
