@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('role.title') }}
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
                                           href="{{ route('role.index') }}">{{ trans('general.Roles') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Roles') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('role.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
               title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.role.search_form')

    </div>
    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('role.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('role.permissions') }}</th>
                    <th class="whitespace-nowrap">{{ trans('role.created_at') }}</th>
                    <th class="whitespace-nowrap">{{ trans('role.updated_at') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['roles']) > 0)
                    @foreach($data['roles'] as $key => $role)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $role->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-success"><b>{{ $role->permissions()->count()  }}</b></h4>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ custom_date($role->created_at) }}</h4>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{  custom_date($role->updated_at) }}</h4>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li><a href="{{ route('role.show', [$role->name]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>
                                            <li><a href="{{ route('role.edit', [$role->name]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}
                                                </a></li>
                                            @if($role->id != 1)
                                                <li><a href="{{ route('role.destroy', [$role->name]) }}"
                                                       class="dropdown-item confirm-delete"> <i data-lucide="trash-2"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }}
                                                    </a></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9"
                            class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $data['roles']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
