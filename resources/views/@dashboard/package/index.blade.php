@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('package.title') }}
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
                                           href="{{ route('package.index') }}">{{ trans('general.Packages') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Packages') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            @if(tenant('id') == null)
                <a href="{{ route('package.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
                   title="{{ trans('general.Add_New') }}">
                    {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
                </a>
            @endif
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.package.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('package.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.package_life_time') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.number_of_users') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.price') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.days') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['packages']) > 0)
                    @foreach($data['packages'] as $key => $package)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ getTrans($package->name, lang()) }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ ($package->packageLifeTime)? getTrans($package->packageLifeTime->display_name, lang()) : '-' }}</td>
                            <td class="whitespace-nowrap">{{ $package->number_of_users }}</td>
                            <td class="whitespace-nowrap">{{ $package->price }}</td>
                            <td class="whitespace-nowrap">{{ $package->days }}</td>
                            <td class="whitespace-nowrap">
                                @if($package->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('package.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('package.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($package->createdByUser)? $package->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($package->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($package->updatedByUser)? $package->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($package->updatedByUser)? custom_date($package->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">

                                            <li><a href="{{ route('package.show', [$package->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>
                                            @if(tenant('id') == null)
                                                <li><a href="{{ route('package.edit', [$package->uuid]) }}"
                                                       class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}
                                                    </a></li>
                                                <li><a href="{{ route('package.destroy', [$package->uuid]) }}"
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
        {{ $data['packages']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
