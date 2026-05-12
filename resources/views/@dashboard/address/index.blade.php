@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('address.title') }}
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
                                           href="{{ route('address.index') }}">{{ trans('general.Addresses') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Addresses') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('address.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
               title="{{ trans('general.Add_New') }}">
                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
            </a>
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.address.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('address.name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.description') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.addressable_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.addressable_model') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('address.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['addresses']) > 0)
                    @foreach($data['addresses'] as $key => $address)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ getTrans($address->name, lang()) }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ getTrans($address->description, lang()) }}</b></h4>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $address->getAddressableName()['objectName'] }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $address->getAddressableName()['modelName'] }}</b></h4>
                            </td>


                            <td class="whitespace-nowrap">
                                @if($address->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('package.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('package.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($address->createdByUser)? $address->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($address->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($address->updatedByUser)? $address->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($address->updatedByUser)? custom_date($address->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li><a href="{{ route('address.show', [$address->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>
                                            <li><a href="{{ route('address.edit', [$address->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}
                                                </a></li>
                                            <li><a href="{{ route('address.destroy', [$address->uuid]) }}"
                                                   class="dropdown-item confirm-delete"> <i data-lucide="trash-2"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }}
                                                </a></li>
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
        {{ $data['addresses']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
