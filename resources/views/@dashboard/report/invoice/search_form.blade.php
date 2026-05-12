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
                    <div class="col-span-6">
                        <label for="type" class="form-label">{{ trans('invoice.search') }}</label>
                        <input type="text" name="search" value="{{request()->get('search')}}"
                               class="form-control " placeholder="Organization Or Package">

                    </div>
                    <div class="col-span-6">
                        <label for="type" class="form-label">{{ trans('invoice.cost') }}</label>
                        <input type="text" name="cost" value="{{request()->get('cost')}}"
                               class="form-control " placeholder="{{ trans('invoice.cost') }}">

                    </div>


{{--                    <div class="col-span-4">--}}
{{--                        <label for="type" class="form-label">{{ trans('invoice.paymentMethod') }}</label>--}}
{{--                        <select name="paymentMethod" id="paymentMethod" data-placeholder="Select Type"--}}
{{--                                class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1"--}}
{{--                                hidden="hidden">--}}
{{--                            <option value="true">Choose</option>--}}
{{--                            @foreach($paymentMethods as $paymentMethod)--}}
{{--                                <option value="{{ $paymentMethod->id }}"--}}
{{--                                        @if(request()->get('paymentMethod') ==  $paymentMethod->id) selected @endif>{{ getTrans($paymentMethod->name, lang()) }}</option>--}}

{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}

                    <div class="col-span-6">
                        <label for="type" class="form-label">{{ trans('invoice.from') }}</label>
                        <input type="date" name="from" class="form-control col-span-3" placeholder="Date From"
                               value="{{request('from')}}">
                    </div>
                    <div class="col-span-6">
                        <label for="type" class="form-label">{{ trans('invoice.to') }}</label>
                        <input type="date" name="to" class="form-control col-span-3" placeholder="Date To"
                               value="{{request('to')}}">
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
