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
            <form method="get" action="{{url()->current()}}">
                <div class="grid grid-cols-12 gap-2">
                    <input type="text" name="search" class="form-control col-span-3" placeholder="Title Or Details">


                    <div class="col-span-3">

                        <select name="type" id="type" data-placeholder="Select Type"
                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"
                                hidden="hidden">
                            <option value="" selected="true">{{trans('general.Mission Type')}}</option>
                            {{--                            <option value="" selected="true">Choose</option>--}}
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ getTrans($type->name, lang()) }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-span-3">
                        <select name="sub_type"
                                class="select2 w-full form-control @error('sub_type_id') border-danger @enderror"
                                required
                                id="sub_type">
                            <option disabled selected>{{trans('mission_report.select_sub_type')}}</option>


                        </select>


                    </div>


                    <div class="col-span-3">
                        {{--                        <label for="type" class="form-label">{{ trans('mission_report.moderator') }}</label>--}}
                        <select name="moderator_id" data-placeholder="Select Moderator"
                                class="tom-select w-full form-control @error('moderator_id') border-danger @enderror"
                                required
                                id="moderator_id">
                            <option selected disabled>{{trans('mission_report.select_moderator')}}</option>
                            @foreach($moderators as $moderator)

                                <option
                                    {{request()->input('moderator_id') == $moderator->id ? 'selected' : ''}} value="{{ $moderator->id }}">{{$moderator->name}}</option>
                            @endforeach
                        </select>

                        @error('moderator_id')
                        <div class="text-danger mt-2">
                            {{--                            {{ $message }}--}}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-3">
                        {{--                        <label for="type" class="form-label">{{ trans('mission_report.reviewers') }}</label>--}}
                        <select name="reviewer_id" data-placeholder="Select reviewr"
                                class="tom-select w-full form-control @error('reviewer_id') border-danger @enderror"
                                required
                                id="reviewer_id">
                            <option selected disabled>{{trans('mission_report.select_reviewer')}}</option>
                            @foreach($reviewers as $reviewer)

                                <option
                                    {{request()->input('reviewer_id') == $reviewer->id ? 'selected' : ''}} value="{{ $reviewer->id }}">{{$reviewer->name}}</option>
                            @endforeach
                        </select>

                        @error('reviewer_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>


                    <div class="col-span-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
