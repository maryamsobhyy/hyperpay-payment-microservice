@extends('@dashboard._layouts.master')

@section('title') {{ trans('branch.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('branch.index') }}">{{ trans('general.Branches') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
{{--{{dd($data['branch'])}}--}}
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 lg:col-span-12">
        <!-- BEGIN: Input -->
        <div class="intro-y box">
            <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                <h2 class="font-medium text-base mr-auto">
                    <i data-lucide="info" class="w-5 h-5 inline-block"></i> {{ trans('branch.Show_branch') }}
                </h2>
            </div>
            <div class="p-5">
                <div class="preview mb-4">
                    <div class="grid grid-cols-12 gap-4">
                        {{--{{dd($organizations)}}--}}
                        <div class="mb-3 col-span-4">
                            <label for="organization_uuid" class="form-label">{{ trans('branch.organization') }}</label>
                            <select name="organization_uuid"
                                    class=" w-full form-control @error('organization_uuid') border-danger @enderror"
                                    id="organization_uuid" disabled>

                                <option
                                    value="">{{ getTrans($data['branch']->organization->name, lang()) }}</option>

                            </select>

                            @error('organization_uuid')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>


                        <div class="col-span-4">
                            <label class="form-label" for="name">{{ trans('branch.name') }} </label>
                            <input class="form-control @error('name') border-danger @enderror "
                                   id="name"
                                   type="text" name="name" disabled
                                   placeholder="{{ trans('general.enter') }} {{ trans('branch.name') }}"
                                   value="{{isset($data['branch']) ?  $data['branch']->name : ""}}">

                            @error('name')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>


                        <div class="col-span-4">
                            <label for="" class="form-label">{{ trans('branch.branch_status') }}</label>

                            <div class="mt-2">
                                <div class="form-check form-switch">
                                    <input id="is_active" name="is_active" disabled
                                           @if(isset($data['branch'])  && $data['branch']->is_active == 1) checked
                                           @endif class="form-check-input" value="1" type="checkbox">
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                            @error('is_active')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div
                            class="col-span-12">
                            <h2 class="font-medium text-base mr-auto">
                                <i data-lucide="plus-square" class="w-5 h-5 inline-block"></i>
                                {{ trans('general.locationDetails') }}
                            </h2>
                        </div>

                        {{--{{dd($data['branch']->address->city_id)}}--}}
                        <div class="mb-3 col-span-4">
                            <label for="branch_city"
                                   class="form-label">{{ trans('general.Areas') }}</label>
                            <select name="branch_city"
                                    class=" w-full form-"
                                     disabled>


                                <option
                                    value="" selected>{{ getTrans($data['branch']->address->city->display_name, lang()) }}</option>

                            </select>

                            @error('branch_city')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3 col-span-4">
                            <label for="branch_area"
                                   class="form-label">{{ trans('general.Cities') }}</label>
                            <select name="branch_area"
                                    class="form-control @error('branch_area') border-danger @enderror"
                                    required id="branch_areas" disabled>


                                <option
                                    value="" selected>{{ getTrans($data['branch']->address->area->display_name, lang()) }}</option>

                            </select>

                            @error('branch_area')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>



{{--                        <div class="col-span-4">--}}
{{--                            <label for=""--}}
{{--                                   class="form-label">{{ trans('location.location_status') }}</label>--}}

{{--                            <div class="mt-2">--}}
{{--                                <div class="form-check form-switch">--}}
{{--                                    <input id="is_active" name="location_is_active" disabled--}}
{{--                                           @if(   isset($data['branch']) && $data['branch']->address->is_active == 1) checked--}}
{{--                                           @endif class="form-check-input" value="1" type="checkbox">--}}
{{--                                    <label class="form-check-label" for="location_is_active">Active</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            @error('location_is_active')--}}
{{--                            <div class="text-danger mt-2">--}}
{{--                                {{ $message }}--}}
{{--                            </div>--}}
{{--                            @enderror--}}
{{--                        </div>--}}


                        <div class="col-span-4">
                            <label class="form-label"
                                   for="Latitude">{{ trans('location.Latitude') }}

                                <!-- Button trigger modal -->
                                <a href="#" data-tw-toggle="modal" data-tw-target="#medium-modal-size-preview">
                                    {{trans('general.Show map')}}
                                </a>

                                <input class="form-control @error('lat') border-danger @enderror "
                                       id="lat"
                                       type="text" name="lat" disabled
                                       placeholder="{{ trans('general.enter') }} {{ trans('branch.lat') }}  .."
                                       value="{{isset($data['branch']) ?  $data['branch']->address->lat : ""}}">


                                @error('lat')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-span-4">
                            <label class="form-label"
                                   for="Latitude">{{ trans('location.longitude') }}
                                <input class="form-control @error('long') border-danger @enderror " disabled
                                       id="long"
                                       type="text" name="long"
                                       placeholder="{{ trans('general.enter') }} {{ trans('branch.long') }}"
                                       value="{{isset($data['branch']) ?  $data['branch']->address->long : ""}}">


                                @error('lat')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div id="medium-modal-size-preview" class="modal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">{{trans('general.selectLocation')}}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body" id="map" style="min-height: 300px">

                                </div>

                                <div class="modal-footer" style="direction: ltr;">
                                    <button type="button" class="btn btn-secondary" data-tw-dismiss="modal">{{trans('general.close')}}</button>
                                    {{--                <button type="button" class="btn btn-primary">Send message</button>--}}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- END: Input -->
    </div>
</div>



@endsection

@section('scripts')
    <script>

    </script>
@endsection
