@extends('web.layouts.master')


@section('content')
    <div class="container">

        <div class="plan-head">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="header-content">
                        @if(app()->getLocale() == 'ar')

                            <h1 class="animate__animated animate__backInUp">
                                من التخطيط إلى التنفيذ <span>ido</span> تطبيق واحد لإدارة أعمالك بكل فعالية وسهولة

                            </h1>

                        @else

                            <h1 class="animate__animated animate__backInUp">
                                From planning to implementation <span>ido</span> one application to manage your business
                                effectively and easily
                            </h1>
                        @endif

                        <img src="{{assets_web('img/heroSection.png')}}"
                             class="img-fluid animate__animated animate__flipInX" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- start our partner -->
    <div class="shadow-circle">
        <div class="container">
            <div class="our-partner">
                <h4> {{trans('landing.OurPartner')}} </h4>
                <div class="row">
                    <div class="col-12 col-md-4 col-lg">
                        <div class="item-part">
                            <img class="animate__animated animate__flipInX" src="{{assets_web('img/par1.svg')}}"
                                 alt="">
                        </div>
                    </div>
                    <!-- 1 -->
                    <div class="col-12 col-md-4 col-lg">
                        <div class="item-part">
                            <img src="{{assets_web('img/par2.svg')}}" alt="">
                        </div>
                    </div>
                    <!-- 2 -->
                    <div class="col-12 col-md-4 col-lg">
                        <div class="item-part">
                            <img src="{{assets_web('img/par3.svg')}}" alt="">
                        </div>
                    </div>
                    <!-- 3 -->
                    <div class="col-12 col-md-4 col-lg">
                        <div class="item-part">
                            <img src="{{assets_web('img/par4.svg')}}" alt="">
                        </div>
                    </div>
                    <!-- 4 -->
                    <div class="col-12 col-md-4 col-lg">
                        <div class="item-part">
                            <img src="{{assets_web('img/par5.svg')}}" alt="">
                        </div>
                    </div>
                    <!-- 5 -->
                </div>
            </div>
            <div id="discover" class="discover">
                <h1> {{trans('landing.Discover')}} </h1>
                <p>
                    {{trans('landing.DiscoverDetails')}}

                </p>
            </div>
            <div class="items-grid">
                <div class="row">
                    <div class="col-12 col-lg-3">
                        <div class="discover-item">
                            <span><img src="{{assets_web('img/Outline.svg')}}" alt=""></span>
                            <h5>{{trans('landing.whyUs')}}</h5>
                            <p>{{trans('landing.whyUsDetails')}}</p>
                        </div>
                        <div class="discover-item">
                            <span><img src="{{assets_web('img/Outline.svg')}}" alt=""></span>
                            <h5>{{trans('landing.employeeControl')}}</h5>
                            <p>{{trans('landing.employeeControlDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="img-phone">
                            <img src="{{assets_web('img/profits.png')}}" class="img-fluid" alt="">
                        </div>
                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="discover-item">
                            <span><img src="{{assets_web('img/Outline.svg')}}" alt=""></span>
                            <h5>{{trans('landing.missionControl')}}</h5>
                            <p>{{trans('landing.missionControlDetails')}}</p>
                        </div>
                        <div class="discover-item">
                            <span><img src="{{assets_web('img/Outline.svg')}}" alt=""></span>
                            <h5>{{trans('landing.violationControl')}}</h5>
                            <p>{{trans('landing.violationControlDetails')}}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- why us -->
            <div id="why-us" class="why-us">
                <div class="our-partner">
                    <h4>{{trans('landing.whyIDo')}}</h4>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why1.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.excellentSupport')}}</h4>
                            <p>{{trans('landing.excellentSupportDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why2.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.excellentUx')}}</h4>

                            <p>{{trans('landing.excellentUxDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why3.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.saveTimeEffort')}}
                            </h4>
                            <p>{{trans('landing.saveTimeEffortDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why2.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.increaseProductivity')}}
                            </h4>
                            <p>{{trans('landing.increaseProductivityDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why3.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.systemImprovement')}}
                            </h4>
                            <p>{{trans('landing.systemImprovementDetails')}}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="item-why">
              <span>
                <img src="{{assets_web('img/why2.svg')}}" alt="">
              </span>
                            <h4>{{trans('landing.availableOnDevices')}}
                            </h4>
                            <p>{{trans('landing.availableOnDevicesDetails')}}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- why us -->
        </div>
    </div>
    <!-- end our partner -->
    <!-- charts  -->

    <div class="plans-charts">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-6">
                    <div class="text-chart">
                        <h4>{{trans('landing.idoStats')}}</h4>
                        <p>{{trans('landing.idoStatsDetails')}}
                        </p>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="img-chart">
                        <img src="{{assets_web('img/stats.png')}}" class="img-fluid" alt="">
                    </div>
                </div>
                <div class="col-12">
                    <div class="plans-ch">

                        <div class="row">
                            <div class="col-12 col-lg-2">
                                <div class="item-chart-p">
                                    <span><img src="{{assets_web('img/t3.svg')}}" alt=""></span>
                                    <h3>+1000</h3>
                                    <p>{{trans('landing.download')}}</p>
                                </div>
                            </div>
                            <div class="col-12 col-lg-2">
                                <div class="item-chart-p">
                                    <span><img src="{{assets_web('img/t2.svg')}}" alt=""></span>
                                    <h3>+1000</h3>
                                    <p>{{trans('landing.users')}} </p>
                                </div>
                            </div>
                            <div class="col-12 col-lg-2">
                                <div class="item-chart-p">
                                    <span><img src="{{assets_web('img/t1.svg')}}" alt=""></span>
                                    <h3>+1000</h3>
                                    <p>{{trans('landing.organizations')}} </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- charts  -->
    <!-- download -->
    <div id="downloadApp" class="download">
        <div class="container">
            <div class="down-tex">
                <h3>{{trans('landing.downloadAppArticle')}}</h3>
                <p>{{trans('landing.downloadAppArticleDetails')}}</p>
                <div class="section-d">
                    <a target="_blank" href="https://apps.apple.com/eg/app/i-do-app/id1664245464"><img
                            src="{{assets_web('img/apple.svg')}}" alt=""></a>
                    <a target="_blank"
                       href="https://play.google.com/store/apps/details?id=com.beetleware.ido&hl=en"><img
                            src="{{assets_web('img/google.svg')}}" alt=""></a>
                </div>
            </div>
        </div>
    </div>
    <!-- download -->
    <div class="container">
        <div class="phone-img">
            <img src="{{assets_web('img/downloadIdo.png')}}" class="img-fluid" alt="">
        </div>
    </div>

@endsection
