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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet"/>
    <style>
        .evidence-card {
            border: 1px solid #ddd; /* Add your preferred border color */
            border-radius: 8px; /* Add border radius for rounded corners */
            padding: 15px; /* Add padding to the card content */
            background-color: #f9f9f9; /* Add your preferred background color */
            margin-bottom: 20px; /* Optional: Add margin for spacing between cards */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Optional: Add box shadow for a lifted effect */
        }
        .bg-green {
            background-color: green !important;
        }

        .bg-red {
            background-color: red !important;
        }
    </style>
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('mission.index') }}">{{ trans('general.Mission') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab"
            data-tabs-toggle="#default-tab-content" role="tablist">
            <li class="me-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="profile-tab" data-tabs-target="#profile"
                        type="button" role="tab" aria-controls="profile"
                        aria-selected="false">{{trans('mission.MainInfo')}}</button>
            </li>
            <li class="me-2" role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="dashboard-tab"
                    data-tabs-target="#dashboard" type="button" role="tab" aria-controls="dashboard"
                    aria-selected="false">{{trans('mission.Date&Times')}}</button>
            </li>
            <li class="me-2" role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="settings-tab" data-tabs-target="#settings" type="button" role="tab" aria-controls="settings"
                    aria-selected="false">{{trans('mission.LocationDetails')}}
                </button>
            </li>
            <li role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="contacts-tab" data-tabs-target="#contacts" type="button" role="tab" aria-controls="contacts"
                    aria-selected="false">{{trans('mission.reviewerList')}}
                </button>
            </li>
            <li role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="attachments-tab" data-tabs-target="#attachments" type="button" role="tab"
                    aria-controls="attachments"
                    aria-selected="false">{{trans('mission.MissionAttachments')}}
                </button>
            </li>
            <li role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="evidence-tab" data-tabs-target="#evidence" type="button" role="tab"
                    aria-controls="evidence"
                    aria-selected="false">{{trans('mission.MissionEvidence')}}
                </button>
            </li>
            <li role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="logs-tab" data-tabs-target="#logs" type="button" role="tab"
                    aria-controls="logs"
                    aria-selected="false">{{trans('mission.MissionLogs')}}
                </button>
            </li>
            <li role="presentation">
                <button
                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                    id="checklists-tab" data-tabs-target="#checklists" type="button" role="tab"
                    aria-controls="checklists"
                    aria-selected="false">{{trans('general.Checklist')}}
                </button>
            </li>
        </ul>
    </div>
    <div id="default-tab-content">
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="profile" role="tabpanel"
             aria-labelledby="profile-tab">

            <div class="b-body row">
                <div class="form-dis col-md-4">
                    <label for="">{{trans('mission.ModeratorName')}}</label>
                    <p>{{$data['mission']->moderator->name}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{ trans("mission.PerformName")}}</label>
                    <p>{{optional($data['mission']->performable)->name}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{ trans("mission.ReviewerName")}}</label>
                    <p>{{optional($data['mission']->reviewer)->name}}</p>
                </div>
                <div class="form-dis col-md-4 ">
                    <label for="">{{trans("mission.MissionType")}}</label>
                    <p>{{getTrans($data['mission']->main_type->display_name,lang())}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.MissionSybType")}}</label>
                    <p>{{getTrans($data['mission']->sub_type->display_name,lang())}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.MissionPriority")}}</label>
                    <p>
                        @if($data['mission']->priority == 1 )
                            <span class="badge badge-primary">{{trans('message.highPriority')}}</span>
                        @elseif( $data['mission']->priority == 2 )
                            <span class="badge badge-success">{{trans('mission.mediumPriority')}}</span>
                        @else
                            <span class="badge badge-danger">{{trans('mission.lowPriority')}}</span>
                        @endif

                    </p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.MissionTitle")}}</label>
                    <p>{{$data['mission']->title}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{ trans("mission.Details")}}</label>
                    <p>{{$data['mission']->details}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{ trans("mission.MissionStatus")}}</label>
                    <p>{{getTrans(optional($data['mission']->status)->status,lang())}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{ trans("mission.MissionReviewStatus")}}</label>
                    <p>{{getTrans(optional($data['mission']->reviewStatus)->status,lang())}}</p>
                </div>
            </div>

        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="dashboard" role="tabpanel"
             aria-labelledby="dashboard-tab">
            <div class="b-body row">


                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.Date&Times")}}</label>
                    <p>{{$data['mission']->date}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.start_at")}}</label>
                    <p>{{$data['mission']->start_at}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.end_at")}}</label>
                    <p>{{$data['mission']->end_at}}</p>
                </div>
                <div class="form-dis col-md-4">
                    <label for="">{{trans("mission.CreatedAt")}}</label>
                    <p>{{\Carbon\Carbon::parse($data['mission']->date)->toDateString() }}
                        - {{\Carbon\Carbon::parse($data['mission']->created_at)->toTimeString() }}</p>
                </div>
            </div>
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="settings" role="tabpanel"
             aria-labelledby="settings-tab">
            <div class="b-body row">


                <div class="form-dis col-md-6">
                    <label for="">{{trans("mission.UserLocation")}}</label>
                    <p>{{$data['mission']->user_location}}</p>
                </div>
                <div class="form-dis col-md-6">
                    <label for="">{{trans("mission.LocationOnMap")}}</label>
                    <a style="color: #0E60FF" target="_blank" href="{{$data['mission']->user_location_link}}">
                        <p>{{$data['mission']->user_location_link}}</p></a>
                </div>

                <div class="form-dis col-md-6">
                    <label for="">{{trans("mission.MissionLocation")}}</label>
                    <p>{{$data['mission']->location}}</p>
                </div>
                {{--                <div class="form-dis col-md-6">--}}
                {{--                    <label for="">{{trans("mission.LocationOnMap")}}</label>--}}
                {{--                    @if(isset($data['mission']->location))--}}
                {{--                        <a style="color: #0E60FF" target="_blank" href="{{$data['mission']->user_location_link}}">--}}
                {{--                            <p>{{$data['mission']->user_location_link}}</p></a>--}}
                {{--                    @else--}}
                {{--                        <p>{{trans('admin.dataNotFound')}}</p>--}}

                {{--                    @endif--}}

                {{--                </div>--}}

            </div>
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="contacts" role="tabpanel"
             aria-labelledby="contacts-tab">
            <div class="p-5">
                <table class="table table-report -mt-2">
                    <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">{{ trans('mission.reviewerName') }}</th>
                        {{--                                <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>--}}
                        {{--                                <th class="whitespace-nowrap">{{ trans('mission.title') }}</th>--}}
                        {{--                                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>--}}

                    </tr>
                    </thead>
                    <tbody>

                    @foreach($data['mission']->reviewers()->latest()->get() as $key => $reviewer)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $reviewer->name }}</b></h4>
                            </td>

                        </tr>

                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="attachments" role="tabpanel"
             aria-labelledby="attachments-tab">
            <div class="p-5">

                @if(isset($data['mission']->audio))
                    <audio controls>
                        <source src="{{$data['mission']->audio}}" type="audio/mp3">
                        Your browser does not support the audio element.
                    </audio>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($data['mission']->images as $image)

                        @if(checkLinkType($image->image) == 'image')
                            <div>
                                <img class="h-auto max-w-full rounded-lg" src="{{$image->image}}" alt="">
                            </div>
                        @elseif(checkLinkType($image->image) == 'video')
                            <video class="w-full" controls>
                                <source src="{{$image->image}}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    @endforeach


                </div>


            </div>
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="evidence" role="tabpanel"
             aria-labelledby="evidence-tab">
            @if(isset($data['mission']->evidence))
                <div class="p-5">
                    <div class="evidence-card">


                        <label> {{trans('mission.evidence_comment')}}</label>

                        <p class="mb-3 text-gray-500 dark:text-gray-400">{{$data['mission']->evidence->comment}}</p>

                    </div>

                    <h3>  {{__('mission.Evidence Attachments')}}</h3>
                    @if(isset($data['mission']->evidence->audio))
                        <audio controls>
                            <source src="{{$data['mission']->evidence->audio}}" type="audio/mp3">
                            Your browser does not support the audio element.
                        </audio>
                    @endif
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($data['mission']->evidence->files as $image)

                            @if(checkLinkType($image->file) == 'image')
                                <div>
                                    <img class="h-auto max-w-full rounded-lg" src="{{$image->file}}" alt="">
                                </div>
                            @elseif(checkLinkType($image->file) == 'video')
                                <video class="w-full" controls>
                                    <source src="{{$image->file}}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                        @endforeach


                    </div>


                </div>
            @else

                <p class="mb-3 text-gray-500 dark:text-gray-400">{{trans('admin.dataNotFound')}}</p>

            @endif
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="logs" role="tabpanel"
             aria-labelledby="logs-tab">
            <div class="p-5">
                <table class="table table-report -mt-2">
                    <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">{{ trans('mission.performer') }}</th>
                        <th class="whitespace-nowrap">{{ trans('mission.description_ar') }}</th>
                        <th class="whitespace-nowrap">{{ trans('mission.description_en') }}</th>
                        <th class="whitespace-nowrap">{{ trans('mission.date') }}</th>

                    </tr>
                    </thead>
                    <tbody>

                    @foreach($data['mission']->logs()->get() as $log)

                        <tr>
                            <td class="whitespace-nowrap">{{$loop->iteration }}</td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $log->user->name }}</b></h4>
                            </td>
                            <td>
                                <h4 class="text-primary"><b>{{ $log->description['ar'] }}</b></h4>
                            </td>
                            <td>
                                <h4 class="text-primary"><b>{{ $log->description['en'] }}</b></h4>
                            </td>
                            <td>
                                <h4 class="text-primary">
                                    <b>{{ \Carbon\Carbon::parse($log->created_at)->format(' Y-m-d H:i:s ') }}</b></h4>
                            </td>

                        </tr>

                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="checklists" role="tabpanel"
             aria-labelledby="checklists-tab">
            <div class="p-5">
                <table class="table table-report -mt-2">
                    <thead>
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">{{ trans('checklist.title') }}</th>
                        <th class="whitespace-nowrap">{{ trans('checklist.active') }}</th>

                    </tr>
                    </thead>
                    <tbody>

                    @foreach($data['mission']->checklists()->get() as $checklist)

                        @php
                            // Fetch the corresponding MissionChecklist record with the checked value
                            $missionChecklist = \App\Models\MissionChecklist::where('mission_id', $data['mission']->id)
                                              ->where('checklist_id', $checklist->id)
                                              ->first();
                            $isChecked = $missionChecklist ? $missionChecklist->checked : 0; // Default to 0 if not found
                        @endphp

                        <tr>
                            <td class="whitespace-nowrap">{{$loop->iteration }}</td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $checklist->title }}</b></h4>
                            </td>

                            <!-- New column for the flag (Yes/No) -->
                            <td class="whitespace-nowrap">
                                {{ $isChecked == 1 ? 'Yes' : 'No' }}
                            </td>
                        </tr>

                    @endforeach



                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

@endsection
