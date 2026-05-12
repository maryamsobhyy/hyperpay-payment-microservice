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
                                <form action="{{route('deleteAccount.postDelete')}}" method="post">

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
                                        <label for="">{{trans('landing.phone')}}</label>
                                        <div class="if">
                                            <img src="{{assets_web('img/calli.svg')}}" alt=""/>
                                            <input name="phone" required type="text" placeholder="{{trans('landing.phonePlaceHolder')}}"/>
                                        </div>
                                    </div>
                                    <div class="input-form">
                                        <label for="">{{trans('landing.password')}} </label>
                                        <div class="if">
                                            <img src="{{assets_web('img/password.svg')}}" alt=""/>
                                            <input required type="password"
                                              name="password"     placeholder="{{trans('landing.passwordPlaceHolder')}}  "/>
                                        </div>
                                    </div>
                                    <button type="submit">{{trans('landing.deleteAccount')}}</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

@stop
