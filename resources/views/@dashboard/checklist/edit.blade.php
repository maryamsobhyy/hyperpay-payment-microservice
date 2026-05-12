@extends('@dashboard._layouts.master')

@section('title') {{ trans('checklist.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('checklist.index') }}">{{ trans('general.Checklist') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Edit') }}</li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('checklist.Edit_checklist') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('checklist.update', [$checklist['data']['checklist']->uuid]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            @include('@dashboard.checklist.form')

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}</button>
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

    </script>
@endsection
