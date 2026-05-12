@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('notification.title') }}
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
                                           href="{{ route('notification.index') }}">{{ trans('general.Notifications') }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col-reverse">
            <div class="intro-y box mt-5">

                <div class="p-5 border-t border-slate-200/60 dark:border-darkmode-400">
                    <a class="flex items-center text-primary font-medium" href=""> <i data-lucide="activity"
                        class="w-4 h-4 mr-2"></i> {{ trans('notification.show_notifcations') }}
                    </a>

                    <a class="flex items-center mt-5" href=""> {{trans('notification.key')}} : 
                        <b class="ml-3"> {{  getTrans($notifcationData->key, lang()) }} </b>
                    </a>
                    <a class="flex items-center mt-5" href=""> {{trans('notification.title')}} : 
                        <b class="ml-3"> {{ lang() == App\Enums\LangEnum::Arabic ?  $notifcationData->title_ar : $notifcationData->title_en }} </b>
                    </a>
                    <a class="flex items-center mt-5" href=""> {{trans('notification.content')}} : 
                        <b class="ml-3"> {{ lang() == App\Enums\LangEnum::Arabic ? $notifcationData->content_ar : $notifcationData->content_en }} </b>
                    </a>

                </div>

            </div>
        </div>
    </div>
@endsection



