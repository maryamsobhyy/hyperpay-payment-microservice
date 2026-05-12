@extends('@dashboard._layouts.master')

@section('title') {{ isset($data['title']) ? $data['title']  : $data['title'] = "user"}} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('user.index') }}">{{ trans('general.Users') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')
{{--{{dd($data)}}--}}
    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Users') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route($data['title'].'.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>
<div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.user.search_form')

</div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('user.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.email') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.phone') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.jop') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('user.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['users']) > 0)
                    @foreach($data['users'] as $key => $user)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $user->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $user->email }}</td>
                            <td class="whitespace-nowrap">{{ $user->phone }}</td>
                            <td class="whitespace-nowrap"> {{$user->is_supervisor == 1 ? trans('user.supervisor') : trans('user.admin')}} </td>
                            <td class="whitespace-nowrap">{{ $user->job_title ? getTrans($user->job_title->display_name, lang()) : '' }}</td>

                            <td class="whitespace-nowrap">
                                @if($user->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('user.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('user.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($user->createdByUser)? $user->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($user->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($user->updatedByUser)? $user->updatedByUser->name : '' }}</h4>
                                <span class="text-gray-200">{{ ($user->updatedByUser)? custom_date($user->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false" data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
{{--                                            <li> <a href="{{ route($data['title'].'.show', [$user->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="eye" class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }} </a> </li>--}}
                                            <li> <a href="{{ route($data['title'].'.edit', [$user->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="edit" class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }} </a> </li>
                                            <li> <a href="{{ route($data['title'].'.destroy', [$user->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>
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
        {{ $data['users']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
