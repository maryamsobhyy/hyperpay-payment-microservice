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
                <th class="whitespace-nowrap">{{ trans('branch.name') }}</th>
                <th class="whitespace-nowrap">{{ trans('branch.organization') }}</th>
                <th class="whitespace-nowrap">{{ trans('branch.address') }}</th>
                <th class="whitespace-nowrap">{{ trans('branch.is_active') }}</th>
                <th class="whitespace-nowrap">{{ trans('branch.created_by') }}</th>

            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $branch)
                    {{--                        @dd($branch->address->city)--}}
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ getTrans($branch->name, lang()) }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ ($branch->organization)? getTrans($branch->organization->name, lang()) : '-' }}</td>
                        <td class="whitespace-nowrap">{{ ($branch->address->city) ? getTrans($branch->address->city->display_name, lang()) : '-' }}</td>

                        <td class="whitespace-nowrap">
                            @if($branch->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('branch.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('branch.no') }}</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($branch->createdByUser)? $branch->createdByUser->name : 'System' }}</h4>
                            <span class="text-gray-200">{{ custom_date($branch->created_at) }}</span>
                        </td>



                    </tr>
                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

