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

                    <div class="col-span-3">

                        <select name="year" id="year" data-placeholder="Year"
                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"
                                hidden="hidden">
                            <option disabled selected>{{trans("general.selectYear")}}</option>
                            @for($i = 2010; $i <= date('Y'); $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor

                        </select>
                    </div>
                    <div class="col-span-3">

                        <select name="month" id="month" data-placeholder="month"
                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"
                                hidden="hidden">
                            <option disabled selected>{{trans("general.selectMonth")}}</option>
                            <?php

                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            ?>


                            @foreach($months as $key => $month)
                                <option value="{{ $key + 1 }}">{{ $month }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-span-3">

                        <select name="department" id="department" data-placeholder="department"
                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"
                                hidden="hidden">
                            <option disabled selected>{{trans("general.departments")}}</option>
                            <?php

                            $departments = [
                                'Holiday', 'Operations', 'Development', 'CEO', 'Marketing', 'Commercial', 'Procurement + Development'
                            ];
                            ?>


                            @foreach($departments as $key => $item)
                                <option value="{{ $key + 1 }}">{{ $item }}</option>
                            @endforeach
                        </select>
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
