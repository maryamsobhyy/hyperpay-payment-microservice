@extends('@dashboard._layouts.master')

@section('title') {{ trans('role.create_title') }} @endsection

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
                                           href="{{ route('role.index') }}">{{ trans('general.Roles') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Create') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <form id="create_form" method="post" enctype="multipart/form-data" action="{{ route('role.store') }}">
        @csrf

        @include('@dashboard.role.form')
    </form>
@endsection

@section('scripts')
    <script>

        function checkAllModule(module_id) {

            if ($("#switch-all-" + module_id).is(':checked')) {

                $(".module_permissions_" + module_id).prop('checked', true);

            } else {

                $(".module_permissions_" + module_id).prop('checked', false);
            }
        }

        function checkAll() {

            if ($("#check_all").is(':checked')) {

                $(".for_check_all").prop('checked', true);

            } else {

                $(".for_check_all").prop('checked', false);
            }
        }

    </script>

@endsection
