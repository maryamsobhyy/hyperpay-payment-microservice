@extends('web.layouts.master')
@section('content')
    @include('sweetalert::alert', ['cdn' => "https://cdn.jsdelivr.net/npm/sweetalert2@9"])

    <header class="body-acc">

        <div class="container">

            <div class="plan-head">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="row  justify-content-center pt-5">
                            <div class="col-12 col-lg-6">
                                <form action="{{route('deleteAccount.otpChecker')}}" method="post">
                                    @csrf
                                    @if(isset($errors) && count($errors) > 0)
                                        @if ($errors->any())
                                            <div class="error">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    @endif
                                    <img src="{{assets_web('img/delete-document.svg')}}" alt=""/>
                                    <h2>{{trans('landing.deleteAccountHeading')}}</h2>
                                    <p>
                                        {{trans('landing.deleteAccountHeadingDetails')}}
                                    </p>
                                    <div class="input-form">
                                        <label for="">{{trans('landing.otp')}}</label>
                                        <div class="if">
                                            <img src="{{assets_web('img/otp.png')}}" alt=""/>
                                            <input name="otp" required type="text" placeholder="{{trans('landing.otpPlaceHolder')}}"/>
                                        </div>
                                    </div>
                                    <button type="submit">{{trans('landing.OtpCheck')}}</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

@stop
