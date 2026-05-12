@extends('@dashboard._layouts.master')

@section('title') {{ trans('role.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('role.index') }}">{{ trans('general.Roles') }}</a></li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('role.Edit_role') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('role.update', [$role['data']['role']->name]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            @include('@dashboard.role.form')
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

        function checkAllModule(module_id) {

            if ($("#switch-all-" + module_id).is(':checked')) {

                $(".module_permissions_" + module_id).prop('checked', true);

            }else {

                $(".module_permissions_" + module_id).prop('checked', false);
            }
        }

        function checkAll() {

            if ($("#check_all").is(':checked')) {

                $(".for_check_all").prop('checked', true);

            }else {

                $(".for_check_all").prop('checked', false);
            }
        }

    </script>
@endsection
