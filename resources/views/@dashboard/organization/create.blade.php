@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('organization.title') }}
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
                                           href="{{ route('organization.index') }}">{{ trans('general.Organizations') }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Create') }}</li>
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
                        <i data-lucide="plus-square"
                           class="w-5 h-5 inline-block"></i> {{ trans('organization.Create_new_organization') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">

                        <form action="{{ route('organization.store') }}" method="post" enctype="multipart/form-data">

                            @csrf

                            @include('@dashboard.organization.form')


                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i data-lucide="save"
                                                                                 class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END: Input -->
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        {{--function checkCommercial()--}}
        {{--{--}}
        {{--    let org_types_commercial  = "{!! json_encode($org_types_commercial) !!}";--}}
        {{--    let selected =  $('#organization_type_uuid').val()--}}


        {{--    console.log(selected,org_types_commercial);--}}
        {{--}--}}
    </script>
@endsection
