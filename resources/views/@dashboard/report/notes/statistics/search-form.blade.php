<!-- BEGIN: Inline Form -->
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
        <h2 class="font-medium text-base mr-auto">
            {{trans('general.Search')}}
        </h2>
        <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">

        </div>
    </div>
    <div id="inline-form" class="p-5">
        <div class="preview">
            <form id="filterSearch" method="get" action="{{url()->current()}}">
                <div class="grid grid-cols-12 gap-2">

                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.searchByCode') }}</label>
                        <input type="text" name="code" class="form-control col-span-3" placeholder="Code"
                               value="{{request('code')}}">

                        @error('code')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.main_type') }}</label>
                        <select name="main_type_id"
                                class="tom-select w-full form-control @error('main_type_id') border-danger @enderror"
                                required
                                id="main_type_id">
                            <option disabled selected>{{trans('mission_reports.select_main_type')}}</option>
                            @foreach($main_types as $main_type)

                                <option
                                    {{request()->input('main_type_id') == $main_type->id ? 'selected' : ''}}  value="{{ $main_type->id }}">{{ getTrans($main_type->display_name, lang()) }}</option>
                            @endforeach
                        </select>

                        @error('main_type_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.type') }}</label>
                        <select name="sub_type_id"
                                class="select2 w-full form-control @error('sub_type_id') border-danger @enderror"
                                required
                                id="sub_type_id">
                            <option disabled selected>{{trans('mission_report.select_sub_type')}}</option>


                            @if(request()->input('sub_type_id'))
                                @foreach($types as $type)

                                    <option
                                        {{request()->input('sub_type_id') == $type->id ? 'selected' : ''}}  value="{{ $type->id }}">{{ getTrans($type->display_name, lang()) }}</option>
                                @endforeach
                            @endif

                        </select>

                        @error('types')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.searchForType') }}</label>
                        <select name="search_type"
                                class="select2 w-full form-control @error('search_type') border-danger @enderror"
                                required
                                id="search_type">
                            <option disabled selected>{{trans('mission_report.select_search_type')}}</option>


                            <option
                                {{request()->input('search_type') == 'Employee' ? 'selected' : ''}}  value="Employee">{{trans('mission_report.employee')}}</option>
                            <option
                                {{request()->input('search_type') == 'Entity' ? 'selected' : ''}}  value="Entity">{{trans('mission_report.entity')}}</option>

                        </select>

                        @error('types')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.performables') }}</label>
                        <select name="performable_id"
                                class="w-full form-control @error('performable_id') border-danger @enderror"
                                required
                                id="performable_id">
                            <option selected disabled>{{trans('mission_report.select_performable')}}</option>
                            @if(request()->input('performable_id'))
                                @foreach($performables as $performable)

                                    <option
                                        {{request()->input('performable_id') == $performable->id ? 'selected' : ''}}  value="{{ $performable->id }}">{{$performable->name}}</option>
                                @endforeach
                            @endif
                        </select>

                        @error('performable_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
{{--                    <div class="col-span-3">--}}
{{--                        <label for="type" class="form-label">{{ trans('mission_report.moderator') }}</label>--}}
{{--                        <select name="moderator_id"--}}
{{--                                class="tom-select w-full form-control @error('moderator_id') border-danger @enderror"--}}
{{--                                required--}}
{{--                                id="moderator_id">--}}
{{--                            <option selected disabled>{{trans('mission_report.select_moderator')}}</option>--}}
{{--                            @foreach($moderators as $moderator)--}}

{{--                                <option--}}
{{--                                    {{request()->input('moderator_id') == $moderator->id ? 'selected' : ''}} value="{{ $moderator->id }}">{{$moderator->name}}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}

{{--                        @error('moderator_id')--}}
{{--                        <div class="text-danger mt-2">--}}
{{--                            {{ $message }}--}}
{{--                        </div>--}}
{{--                        @enderror--}}
{{--                    </div>--}}
{{--                    <div class="col-span-3">--}}
{{--                        <label for="type" class="form-label">{{ trans('mission_report.reviewers') }}</label>--}}
{{--                        <select name="moderator_id"--}}
{{--                                class="tom-select w-full form-control @error('reviewer_id') border-danger @enderror"--}}
{{--                                required--}}
{{--                                id="reviewer_id">--}}
{{--                            <option selected disabled>{{trans('mission_report.select_reviewer')}}</option>--}}
{{--                            @foreach($reviewers as $reviewer)--}}

{{--                                <option--}}
{{--                                    {{request()->input('reviewer_id') == $reviewer->id ? 'selected' : ''}} value="{{ $reviewer->id }}">{{$reviewer->name}}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}

{{--                        @error('reviewer_id')--}}
{{--                        <div class="text-danger mt-2">--}}
{{--                            {{ $message }}--}}
{{--                        </div>--}}
{{--                        @enderror--}}
{{--                    </div>--}}
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.mission_status') }}</label>
                        <select name="status_id"
                                class="tom-select w-full form-control @error('status_id') border-danger @enderror"
                                required
                                id="status_id">
                            <option selected disabled>{{trans('mission_report.select_status')}}</option>
                            @foreach($statuses as $status)

                                <option
                                    {{request()->input('status_id') == $status->id ? 'selected' : ''}}  value="{{ $status->id }}">{{getTrans($status->status,lang())}}</option>
                            @endforeach
                        </select>

                        @error('status_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('mission_report.mission_review_status') }}</label>
                        <select name="review_status_id"
                                class="tom-select w-full form-control @error('review_status_id') border-danger @enderror"
                                required
                                id="review_status_id">
                            <option selected disabled>{{trans('mission_report.select_status')}}</option>
                            @foreach($reviewer_statuses as $reviewer_status)

                                <option
                                    {{request()->input('review_status_id') == $reviewer_status->id ? 'selected' : ''}}  value="{{ $reviewer_status->id }}">{{getTrans($reviewer_status->status,lang())}}</option>
                            @endforeach
                        </select>

                        @error('review_status_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('user.from') }}</label>
                        <input type="date" name="from" class="form-control col-span-3" placeholder="Date From"
                               value="{{request()->input('from')}}">
                    </div>
                    <div class="col-span-3">
                        <label for="type" class="form-label">{{ trans('user.to') }}</label>
                        <input type="date" name="to" class="form-control col-span-3" placeholder="Date To"
                               value="{{request()->input('to')}}">
                    </div>
                    <div class="col-span-3 mt-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
