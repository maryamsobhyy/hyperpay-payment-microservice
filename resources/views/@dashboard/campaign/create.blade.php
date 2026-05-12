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

    @if($errors->has('checkbox_data'))
        <div class="alert alert-danger">{{ $errors->first('checkbox_data') }}</div>
    @endif
    <br/>
    @if($errors->has('title_ar'))
        <div class="alert alert-danger">{{ $errors->first('title_ar') }}</div>
    @endif
    <br/>
    @if($errors->has('title_en'))
        <div class="alert alert-danger">{{ $errors->first('title_en') }}</div>
    @endif
    <br/>
    @if($errors->has('content_ar'))
        <div class="alert alert-danger">{{ $errors->first('content_ar') }}</div>
    @endif
    <br/>
    @if($errors->has('content_en'))
        <div class="alert alert-danger">{{ $errors->first('content_en') }}</div>
    @endif
    <br/>
    @if($errors->has('client_type'))
        <div class="alert alert-danger">{{ $errors->first('client_type') }}</div>
    @endif

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Campaign') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <button onclick="checkAllValuesToSubmit()" data-tw-toggle="modal" data-tw-target="#mail-modal"
               class="btn btn-primary waves-effects  mr-2 ">{{ trans('campaign.Send_mail') }}</button>

           <button onclick="checkAllValuesToSubmit()" data-tw-toggle="modal" data-tw-target="#sms-modal"
            class="btn btn-primary waves-effects  mr-2 "> {{ trans('campaign.send_sms') }}</button>

            <button onclick="checkAllValuesToSubmit()" data-tw-toggle="modal" data-tw-target="#notification-modal"
               class="btn btn-primary waves-effects  mr-2 ">{{ trans('campaign.Send_notification') }}</button>

        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.campaign.search_campaign_index')

    </div>

    <hr class="my-4"/>


    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('campaign.Name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('campaign.Email') }}</th>


                    <th class="whitespace-nowrap">{{ trans('campaign.Mobile') }}</th>
                    <th class="whitespace-nowrap">
{{--                        <div class="custom-control custom-checkbox">--}}
{{--                            <input type="checkbox" class="custom-control-input" onclick="selectAll()"--}}
{{--                                   id="customCheck2">--}}
{{--                            <label class="custom-control-label" for="customCheck2"> Select All</label>--}}

{{--                        </div>--}}
                        <div class="form-check form-switch mb-2">
                            <input id="customCheck2"
                                   class="form-check-input" onclick="selectAll()" type="checkbox">
                            <label class="form-check-label" for="customCheck2"> {{ trans('campaign.select_all') }}</label>
                        </div>
{{--                        <div class="custom-control custom-checkbox">--}}
{{--                            <input type="checkbox" class="custom-control-input" onclick="selectAll()"--}}
{{--                                   id="check_page">--}}
{{--                            <label class="custom-control-label" for="check_page"> {{ trans('campaign.select_page') }} </label>--}}
{{--                        </div>--}}
                        <div class="form-check form-switch">
                            <input id="check_page"
                                   class="form-check-input" onclick="selectAll()"  type="checkbox">
                            <label class="form-check-label" for="check_page"> {{ trans('campaign.select_page') }}  </label>
                        </div>
                    </th>
                    {{--                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>/--}}
                </tr>
                </thead>
                <tbody id="more_result">

                @if(count($users) > 0)

                    @foreach($users as $key => $user)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{$user->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $user->email }}</td>
                            <td class="whitespace-nowrap">{{ $user->phone }}</td>

                            <td>
                                @if(tenant('id') == null)
                                    <div class="form-check form-switch">
                                        <input  id="check_{{ $loop->iteration }}" name="receiver[]"
                                            class="form-check-input checkbox-mark users-receiver"
                                            value="{{ $user->tenant_id }}" type="checkbox">

                                        <label class="form-check-label" for="check_{{ $loop->iteration }}"> {{ trans('campaign.select_this') }} </label>
                                    </div>
                                @else

                                    <div class="form-check form-switch">
                                            <input  id="check_{{ $loop->iteration }}" name="receiver[]"
                                                class="form-check-input checkbox-mark users-receiver"
                                                value="{{ $user->id }}" type="checkbox">
                                            <label class="form-check-label" for="check_{{ $loop->iteration }}"> {{ trans('campaign.select_this') }} </label>
                                    </div>

                                @endif

                            </td>


                            {{--                            <td class="whitespace-nowrap">--}}
                            {{--                                <div class="dropdown">--}}
                            {{--                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false" data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>--}}
                            {{--                                    <div class="dropdown-menu w-40">--}}
                            {{--                                        <ul class="dropdown-content">--}}
                            {{--                                            <li> <a href="{{ route('campaign.show', [$user->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="eye" class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }} </a> </li>--}}
                            {{--                                            <li> <a href="{{ route('campaign.edit', [$user->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="edit" class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }} </a> </li>--}}
                            {{--                                            <li> <a href="{{ route('campaign.destroy', [$user->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>--}}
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
            @if ($users->count() >= 10)
                <div class=" justify-content-center" style="text-align: center"
                     id="div_link_to_more_result">
                    <a href="##" class="btn btn-danger " id="link_to_get_more_result"
                       onclick="loadMoreResult()">
                        {{ trans('campaign.Show_more') }}
                    </a>
                </div>
            @endif

            <input type="hidden" id="page-campaigns-id" value="2">
            <input type="hidden" id="page-campaigns-last" value="2">
        </div>
    </div>


    <!-- BEGIN: Send Mail Modal -->
    <div id="mail-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">
                    {{ trans('campaign.new_order') }} 
                    </h2>
                </div>
                <form action="{{ route('campaign.send-mail') }}" method="post">
                    @csrf

                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                       
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.title_arabic') }} </label>
                            <input id="pos-form-3" type="text" name="title_ar" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.content_arabic') }}</label>
                            <textarea id="pos-form-3" type="text" name="content_ar" class="form-control flex-1"></textarea>

                        </div>
                        <input type="hidden" name="search" value="{{ request()->query('search') }}">
                        <input type="hidden" name="start_at" value="{{ request()->query('start_at') }}">
                        <input type="hidden" name="end_at" value="{{ request()->query('end_at') }}">
                        <input type="hidden" name="client_type" value="{{isset($type) ? $type :  'admins'}}">
                        <input type="hidden" name="checkbox_data" class="checked_ids">
                        <input type="hidden" name="checkAll_values" class="checkAll_valuess">
                        <input type="hidden" name="type" value="mail">


                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.title_english') }} </label>
                            <input id="pos-form-3" type="text" name="title_en" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.content_english') }} </label>
                            <textarea id="pos-form-3" type="text" name="content_en" class="form-control flex-1"></textarea>

                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-32 mr-1 waves-effects">
                        {{ trans('campaign.cancel') }} 
                        </button>
                        <button type="submit"  class="btn btn-primary w-32 waves-effects">{{ trans('campaign.send_email') }} </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- BEGIN: New SMS Modal -->
    <div id="sms-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">
                        {{ trans('campaign.new_order') }} 
                    </h2>
                </div>
                <form action="{{ route('campaign.send-sms') }}" method="post">
                    @csrf
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.title_arabic') }} </label>
                            <input id="pos-form-3" type="text" name="title_ar" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.content_arabic') }} </label>
                            <textarea id="pos-form-3" type="text" name="content_ar" class="form-control flex-1"></textarea>

                        </div>
                        <input type="hidden" name="search" value="{{ request()->query('search') }}">
                        <input type="hidden" name="start_at" value="{{ request()->query('start_at') }}">
                        <input type="hidden" name="end_at" value="{{ request()->query('end_at') }}">
                        <input type="hidden" name="client_type" value="{{isset($type) ? $type :  'users'}}">
                        <input type="hidden" name="checkbox_data" class="checked_ids">
                        <input type="hidden" name="checkAll_values" class="checkAll_valuess">
                        <input type="hidden" name="type" value="sms">


                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.title_english') }} </label>
                            <input id="pos-form-3" type="text" name="title_en" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label">{{ trans('campaign.content_english') }}</label>
                            <textarea id="pos-form-3" type="text" name="content_en" class="form-control flex-1"></textarea>

                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-32 mr-1 waves-effects">
                            {{ trans('campaign.cancel') }} 

                        </button>
                        <button type="submit"  class="btn btn-primary w-32 waves-effects"> {{ trans('campaign.send_sms') }}  </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- BEGIN: New Notification Modal -->
    <div id="notification-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">
                    {{ trans('campaign.new_order') }} 
                    </h2>
                </div>
                <form action="{{ route('campaign.send-notification') }}" method="post">
                    @csrf
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label">{{ trans('campaign.title_arabic') }}</label>
                            <input id="pos-form-3" type="text" name="title_ar" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.content_arabic') }} </label>
                            <textarea id="pos-form-3" type="text" name="content_ar" class="form-control flex-1"></textarea>

                        </div>
                        <input type="hidden" name="search" value="{{ request()->query('search') }}">
                        <input type="hidden" name="start_at" value="{{ request()->query('start_at') }}">
                        <input type="hidden" name="end_at" value="{{ request()->query('end_at') }}">
                        <input type="hidden" name="client_type" value="{{isset($type) ? $type :  'users'}}">
                        <input type="hidden" name="checkbox_data" class="checked_ids">
                        <input type="hidden" name="checkAll_values" class="checkAll_valuess">
                        <input type="hidden" name="type" value="notification">


                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.title_english') }} </label>
                            <input id="pos-form-3" type="text" name="title_en" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label"> {{ trans('campaign.content_english') }} </label>
                            <textarea id="pos-form-3" type="text" name="content_en" class="form-control flex-1"></textarea>

                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-32 mr-1 waves-effects">
                        {{ trans('campaign.cancel') }} 
                        </button>
                        <button type="submit"  class="btn btn-primary w-32 waves-effects">     {{ trans('campaign.send_notification') }}  </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // $(document).ready(function() {
        //     // console.log(1);
        //     // $("#content_ar").summernote({
        //     //     height: 80,
        //     //     minHeight: null,
        //     //     maxHeight: null,
        //     //     focus: !1
        //     // })
        // });

        function loadMoreResult() {
            event.preventDefault();


            let search = "{{ request()->query('search') }}";
            let start_at = "{{ request()->query('start_at') }}";
            let end_at = "{{ request()->query('end_at') }}";
            let type = $("#campaign_type").val();

            let checkAll = 0;

            if ($('#customCheck2').is(':checked')) {
                checkAll = 1;
            }


            var page = $("#page-campaigns-id").val();
            var last_page = $("#page-campaigns-last").val();

            $("#page-campaigns-id").remove();
            $("#page-campaigns-last").remove();

            let path = '{{ route('campaign.show.more', 'page') }}' + '=' + page;

            $.ajax({
                type: "get",
                url: path,
                data: {
                    search: search,
                    start_at: start_at,
                    end_at: end_at,
                    checkAll: checkAll,
                    type: type
                },

                success: function (data) {

                    if (data.html == "") {

                        $('#link_to_get_more_result').hide();


                        $('#div_link_to_more_result').append(
                            "<p id='no_data' >{{ __('لا يوجد نتائج') }}</p>");

                        return;
                    }

                    $("#more_result").append(data.html);
                }
            });
        }
    </script>




    <script>
        $('.waves-effects').on("click", function () {

            var checkbox_list = [];

            $(".checked_ids").val("");

            $(".checkbox-mark").each(function () {
                if ($(this).is(":checked")) {
                    checkbox_list.push($(this).val());
                }
            });

            if (checkbox_list.length > 0) {
                var checkbox_json = JSON.stringify(checkbox_list);
                $(".checked_ids").val(checkbox_json);
            }
        });


        function selectAll() {
            if ($('#customCheck2').is(':checked') || $('#check_page').is(':checked')) {
                $('.users-receiver').prop('checked', true);
            } else {
                $('.users-receiver').prop('checked', false);
            }
        }

        function checkAllValuesToSubmit() {
            console.log(2);
            if ($('#customCheck2').is(':checked')) {
                $('.checkAll_valuess').val(1);

            } else {
                $('.checkAll_valuess').val(0);
            }
        }
    </script>
@endsection
