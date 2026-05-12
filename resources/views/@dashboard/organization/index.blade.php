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
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Organizations') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('organization.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
               title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>

    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.organization.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('organization.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.owner_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.domain') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.email') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.phone') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.organization_type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.code') }}</th>

                    <th class="whitespace-nowrap">{{ trans('organization.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('organization.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['organizations']) > 0)
                    @foreach($data['organizations'] as $key => $organization)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ ($organization->name) }}</b></h4>

                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ ($organization->owner_name) }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b><a
                                            href="https://{{$organization->domain .'/login' ??""}}">{{  $organization->domain ?? "" }}</a></b>
                                </h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $organization->email }}</td>
                            <td class="whitespace-nowrap">{{ $organization->phone }}</td>

                            <td class="whitespace-nowrap">{{ ($organization->organizationType)? getTrans($organization->organizationType->display_name, lang()) : '-' }}</td>
                            <td class="whitespace-nowrap">{{ $organization->code }}</td>


                            <td class="whitespace-nowrap">
                                @if($organization->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('organization.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('organization.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($organization->createdByUser)? $organization->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($organization->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($organization->updatedByUser)? $organization->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($organization->updatedByUser)? custom_date($organization->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li><a href="{{ route('organization.show', [$organization->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>
                                            <li><a href="{{ route('organization.edit', [$organization->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}
                                                </a></li>
                                            @if($organization->is_active == 1)
                                            <li><a href="{{ route('organization.deactivate', [$organization->uuid]) }}"  class="dropdown-item ">

                                                    {{ trans('general.non_active') }}

                                                </a></li>
                                            @else

                                                <li><a href="{{ route('organization.activate', [$organization->uuid]) }}"
                                                       class="dropdown-item "> <i data-lucide="edit"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.activate') }}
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
        {{ $data['organizations']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
