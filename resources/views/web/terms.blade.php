@extends('web.layouts.master')
@section('content')


    <header class="body-acc">

        <div class="container">

            <div class="plan-head">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div class="row  justify-content-center pt-5">
                            <div class="col-12 col-lg-6">
                                <h2>{{trans('landing.TermsAndConditions')}}</h2>
                                <p>
                                    {!! app()->getLocale() == 'ar' ? \App\Models\Setting::where('name' , 'terms_ar')->first()->value : \App\Models\Setting::where('name', 'terms_en')->first()->value !!}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

@stop
