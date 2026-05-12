@extends('@dashboard._layouts.master')

@section('title') {{ trans('campaign.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('campaign.index') }}">{{ trans('general.Campaign') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Campaign') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('campaign.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.campaign.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('campaign.Title') }}</th>
                    <th class="whitespace-nowrap">{{ trans('campaign.Type') }}</th>


                    <th class="whitespace-nowrap">{{ trans('campaign.Created_by') }}</th>

{{--                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>/--}}
                </tr>
                </thead>
                <tbody>
                @if(count($data['campaigns']) > 0)
                    @foreach($data['campaigns'] as $key => $campaign)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{$campaign->title_ar }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $campaign->type }}</td>


                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($campaign->createdByUser)? $campaign->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($campaign->created_at) }}</span>
                            </td>



{{--                            <td class="whitespace-nowrap">--}}
{{--                                <div class="dropdown">--}}
{{--                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false" data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>--}}
{{--                                    <div class="dropdown-menu w-40">--}}
{{--                                        <ul class="dropdown-content">--}}
{{--                                            <li> <a href="{{ route('campaign.show', [$campaign->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="eye" class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }} </a> </li>--}}
{{--                                            <li> <a href="{{ route('campaign.edit', [$campaign->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="edit" class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }} </a> </li>--}}
{{--                                            <li> <a href="{{ route('campaign.destroy', [$campaign->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>--}}
{{--                                        </ul>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </td>--}}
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
        {{ $data['campaigns']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
