@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('user.title') }}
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
                                           href="{{ route('user.index') }}">{{ trans('general.Users') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{ getTrans($data['user']->name, lang()) }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="row">
    <div class="col-12">
    <div class="">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 flex-none lg:w-20 lg:h-20 image-fit mb-5 relative" style="margin:auto;">
                                    <img alt="Midone - HTML Admin Template" class="rounded-full"
                                         src="{{$data['user']->image}}">

                                </div>
                            </div>
    </div>
</div>
                    <div class="preview mb-4">
                        <div class="grid grid-cols-12 gap-4">


                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.name') }}</label>
                                <input class="form-control" type="text" value="{{ $data['user']->name }}" disabled>
                            </div>


                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.email') }}</label>
                                <input type="text" class="form-control" value="{{ $data['user']->email }}" disabled>
                            </div>

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.phone') }}</label>
                                <input type="text" class="form-control" value="{{ $data['user']->phone }}" disabled>
                            </div>

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.jop') }}</label>
                                <input type="text" class="form-control" value="{{ $data['user']->jop }}" disabled>
                            </div>

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.type') }}</label>
                                <input type="text" class="form-control" value="{{ $data['user']->type }}" disabled>
                            </div>

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('user.user_status') }}</label>
                                <div class="mt-2">
                                    <div class="form-check form-switch">
                                        <input id="is_active" name="is_active"
                                               @if($data['user']->is_active == 1) checked @endif disabled value="1"
                                               class="form-check-input" type="checkbox">
                                        <label class="form-check-label" for="is_active">Active</label>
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
