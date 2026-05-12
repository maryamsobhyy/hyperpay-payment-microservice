@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('mission.title') }}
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
                                           href="{{ route('mission.index') }}">{{ trans('general.Missions') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Missions') }}</h2>
        {{--        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">--}}
        {{--            <a href="{{ route('mission.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">--}}
        {{--                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>--}}
        {{--            </a>--}}
        {{--        </div>--}}
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.mission.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('mission.main_type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.performable_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.missionTitle') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.sub_type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.created_at') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.start_at') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.end_at') }}</th>

                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>

                @if(count($data['missions']) > 0)
                    @foreach($data['missions'] as $key => $mission)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">{{ getTrans($mission->main_type->display_name,lang())}}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $mission->moderator->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">
                                    <b>{{ $mission->performable ? $mission->performable->name : '-' }}</b></h4>
                            </td>
                            {{--                            <td class="whitespace-nowrap">{{ ($mission->branch)? getTrans($mission->branch->name, lang()) : '-' }}</td>--}}
                            <td class="whitespace-nowrap">{{ $mission->title}}</td>

                            <td class="whitespace-nowrap">{{ $mission->details}}</td>
                            <td class="whitespace-nowrap">{{ getTrans($mission->sub_type->display_name,lang())}}</td>

                            <td class="whitespace-nowrap">{{ $mission->created_at->format('Y-m-d')}}</td>
                            <td class="whitespace-nowrap">{{ $mission->start_at ? \Carbon\Carbon::parse($mission->start_at)->format('Y-m-d H:i') :  '-'}}</td>
                            <td class="whitespace-nowrap">{{ $mission->end_at ? \Carbon\Carbon::parse($mission->end_at)->format('Y-m-d H:i') :  '-'}}</td>
                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            @can('view_mission')
                                                <li><a href="{{ route('mission.show', [$mission->uuid]) }}"
                                                       class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                    </a></li>
                                            @endcan
                                            {{--                                            @can('update_mission')--}}
                                            <li><a href="{{ route('mission.extension', [$mission->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Extensions') }}
                                                </a></li>
                                            {{--                                            @endcan--}}
                                            @can('delete_mission')
                                                <li><a href="{{ route('mission.destroy', [$mission->uuid]) }}"
                                                       class="dropdown-item confirm-delete"> <i data-lucide="trash-2"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }}
                                                    </a></li>
                                            @endcan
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
        {{ $data['missions']->links() }}
    </div>

@endsection

@section('scripts')
    <script>
        $("#type").on('change', function () {

            $.ajax({
                type: "GET",
                url: '{{route('notes.report.get_sub_types_by_main_type')}}',
                data: {
                    main_type_id: $(this).val()
                }
                , success: function (data) {
                    console.log(data);
                    $("#sub_type").html(data.data);
                    $("#sub_type").select2();

                }
            });


        })
    </script>
@endsection
