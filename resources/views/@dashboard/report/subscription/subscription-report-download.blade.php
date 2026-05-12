<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta charset="UTF-8">
<style>
    * {
        font-family: 'Amiri', serif;
    }
</style>


<div class="intro-y box col-span-12">
    <div class="overflow-auto">

        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">#</th>
                <th class="whitespace-nowrap">{{ trans('subscription.organization_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.package_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.start_date') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.end_date') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.days') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.price') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.is_active') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.created_by') }}</th>
                <th class="whitespace-nowrap">{{ trans('subscription.updated_by') }}</th>
                {{--                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>--}}
            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $subscription)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">
                                <b>{{ getTrans($subscription->organization->name, lang()) }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ getTrans($subscription->package->name, lang()) }}</b>
                            </h4>
                        </td>
                        <td class="whitespace-nowrap">{{ $subscription->start_date}}</td>
                        <td class="whitespace-nowrap">{{ $subscription->end_date}}</td>
                        <td class="whitespace-nowrap">{{ $subscription->package->days}}</td>
                        <td class="whitespace-nowrap">{{ $subscription->package->price }}</td>

                        <td class="whitespace-nowrap">
                            @if($subscription->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('subscription.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('subscription.no') }}</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($subscription->createdByUser)? $subscription->createdByUser->name : 'System' }}</h4>
                            <span class="text-gray-200">{{ custom_date($subscription->created_at) }}</span>
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($subscription->updatedByUser)? $subscription->updatedByUser->name : '' }}</h4>
                            <span
                                class="text-gray-200">{{ ($subscription->updatedByUser)? custom_date($subscription->updated_at) : '' }}</span>
                        </td>


                    </tr>
                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

