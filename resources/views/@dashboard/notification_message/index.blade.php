@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('notification_message.title') }}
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
                                           href="{{ route('notification_message.index') }}">{{ trans('general.Supports') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.notification_message.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('notification_message.key   ') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification_message.title') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification_message.status') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification_message.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification_message.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['notification_messages']) > 0)
                    @foreach($data['notification_messages'] as $key => $notification_message)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{$notification_message->key}}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ getTrans($notification_message->title,lang())}}</td>


                            <td class="whitespace-nowrap">
                                @if($notification_message->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('notification_message.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('notification_message.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($notification_message->createdByUser)? $notification_message->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($notification_message->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($notification_message->updatedByUser)? $notification_message->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($notification_message->updatedByUser)? custom_date($notification_message->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">

                                <a href="javascript:;"  data-tw-toggle="modal" data-tw-target="#new-order-modal_{{$notification_message->uuid}}" class="btn btn-primary">
                                    {{ trans('general.Actions') }}</a>


                            </td>
                        </tr>
                        @include('@dashboard.notification_message.create',['notification_message' => $notification_message])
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
        {{ $data['notification_messages']->links() }}
    </div>


@endsection

@section('scripts')
    <script>

    </script>
@endsection
