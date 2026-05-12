@extends('@dashboard._layouts.master')

@section('title') {{ trans('area.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('city.index') }}">{{ trans('general.Areas') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')


    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{ getTrans($data['city']->display_name, lang()) }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <div class="grid grid-cols-12 gap-4">


                            <div class="col-span-4">
                                <label for="name" class="form-label">{{ trans('city.name') }}</label>
                                <input id="name" name="name" type="text" class="form-control @error('name') border-danger @enderror"
                                       placeholder="{{ trans('city.enter_name') }}"
                                       value="{{isset($data['city']) ? $data['city']->name : ''}}" disabled>
                                @error('name')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            @foreach(langs() as $lang)
                                <div class="col-span-4">
                                    <label class="form-label" for="display_name_{{ $lang }}">{{ trans('city.display_name') }} ({{ $lang }})</label>
                                    <input class="form-control @error('display_name_'.$lang) border-danger @enderror "
                                           id="display_name_{{ $lang }}"
                                           type="text" name="display_name_{{ $lang }}" disabled
                                           placeholder="{{ trans('general.enter') }} {{ trans('city.display_name') }} {{ $lang }} .."
                                           value="{{isset($data['city']) ? getTrans($data['city']->display_name, $lang) : "" }}">



                                </div>
                            @endforeach

{{--                            <div class="col-span-3">--}}
{{--                                <div class="" >--}}
{{--                                    <div class="border-2 border-dashed shadow-sm border-slate-200/60 dark:border-darkmode-400 rounded-md p-5">--}}
{{--                                        <div class="h-40 relative image-fit cursor-pointer zoom-in mx-auto">--}}
{{--                                            <img id="output" class="rounded-md" alt=""--}}
{{--                                                 src="{{isset($data['city']) ? $data['city']->image : assets_url('images/avatar.png')}}">--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-span-4">
                                <label for="" class="form-label">{{ trans('ad.ad_status') }}</label>

                                <div class="mt-2">
                                    <div class="form-check form-switch">
                                        <input id="is_active" name="is_active" disabled
                                               @if(isset($data['city']) && $data['city']->is_active == 1) checked
                                               @endif  class="form-check-input" value="1" type="checkbox">
                                        <label class="form-check-label" for="is_active">{{trans('general.active')}}</label>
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
