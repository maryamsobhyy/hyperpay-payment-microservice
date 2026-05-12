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
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Checklist') }}</h2>
        @can('create_checklist')
            <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
                <a href="{{ route('checklist.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">
                    {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
                </a>
            </div>

        @endcan
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.checklist.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('checklist.title') }}</th>
                    <th class="whitespace-nowrap">{{ trans('checklist.active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['checklists']) > 0)
                    @foreach($data['checklists'] as $key => $checklist)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{$checklist->title}}</b></h4>
                            </td>


                            <td class="whitespace-nowrap">
                                @if($checklist->active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('entity.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('entity.no') }}</span>
                                @endif
                            </td>


                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false" data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
@can('update_checklist')

                                                <li><a href="{{ route('checklist.edit', [$checklist->uuid]) }}"
                                                       class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}
                                                    </a></li>
                                            @endcan
    @can('delete_checklist')

                                            <li> <a href="{{ route('checklist.destroy', [$checklist->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>

        @endcan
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
        {{ $data['checklists']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
