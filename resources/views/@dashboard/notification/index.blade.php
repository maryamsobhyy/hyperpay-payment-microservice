@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('notification.title') }}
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
                                           href="{{ route('notification.index') }}">{{ trans('general.Notifications') }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.notification.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('notification.key   ') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification.title') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification.content') }}</th>
                    <th class="">{{ trans('notification.sent_to') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification.created_at') }}</th>
                    <th class="whitespace-nowrap">{{ trans('notification.read_at') }}</th>
                    {{--                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>--}}
                </tr>
                </thead>
                <tbody>
                {{--                {{dd($data)}}--}}
                @if(count($data) > 0)
                    @foreach($data as $notification)

                            <?php
                            if (tenant('id') != null) {

                                $notification_data = json_decode($notification->data);
                                $new_data = json_decode($notification_data, true);

                            } else {
                                $new_data = json_decode($notification->data, true);
                                $new_data = json_decode($new_data, true);
                            }
                            ?>
                        <tr>
                            <td class="whitespace-nowrap">{{ $loop->iteration  }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{$new_data['key']}}</b></h4>

                            </td>
                            <td class="whitespace-nowrap">{{$new_data['title_ar']}}</td>
                            <td class="whitespace-nowrap">{{$new_data['title_en']}}</td>
                            <td>
                                {{ $notification->notifiable->name  }}
                            </td>
                            <td>{{$notification->created_at}}</td>
                            <td>{{$notification->read_at ?? '---' }}</td>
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
        {{ $data->links() }}
    </div>

@endsection
