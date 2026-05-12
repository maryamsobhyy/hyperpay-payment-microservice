@extends('@dashboard._layouts.master')

@section('title') {{ trans('entity.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('entity.index') }}">{{ trans('general.Entities') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Entities') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('entity.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.entity.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('entity.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('entity.branch') }}</th>
                    <th class="whitespace-nowrap">{{ trans('entity.details') }}</th>
                    <th class="whitespace-nowrap">{{ trans('entity.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('entity.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('entity.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['entities']) > 0)
                    @foreach($data['entities'] as $key => $entity)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ getTrans($entity->name, lang()) }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ ($entity->branch)? getTrans($entity->branch->name, lang()) : '-' }}</td>
                            <td class="whitespace-nowrap">{{ getTrans($entity->details, lang()) }}</td>

                            <td class="whitespace-nowrap">
                                @if($entity->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('entity.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('entity.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($entity->createdByUser)? $entity->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($entity->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($entity->updatedByUser)? $entity->updatedByUser->name : '' }}</h4>
                                <span class="text-gray-200">{{ ($entity->updatedByUser)? custom_date($entity->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false" data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li> <a href="{{ route('entity.show', [$entity->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="eye" class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }} </a> </li>
                                            <li> <a href="{{ route('entity.edit', [$entity->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="edit" class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }} </a> </li>
                                            <li> <a href="{{ route('entity.destroy', [$entity->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9" class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $data['entities']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
