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
                    <div class="col-span-4">

                        <input type="text" name="name" class="form-control col-span-3"
                               placeholder="{{ trans('city.city_name') }}">
                    </div>
                    <div class="col-span-4">

                        <select name="city_name" id="city_name" data-placeholder="Select Type"
                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"
                                hidden="hidden">
                            <option disabled selected>{{trans('city.Area_name')}}</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}"
                                        @if(request()->get('city_name') ==  $city->id) selected @endif>{{ getTrans($city->name, lang()) }}</option>

                            @endforeach
                        </select>
                    </div>


                    <div class="col-span-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{ trans('area.Search') }}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{ trans('area.Reset') }}</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
