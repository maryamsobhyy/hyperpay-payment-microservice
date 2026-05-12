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
                <th class="whitespace-nowrap">{{ trans('support.owner') }}</th>
                <th class="whitespace-nowrap">{{ trans('support.type') }}</th>
                <th class="whitespace-nowrap">{{ trans('support.status') }}</th>
                <th class="whitespace-nowrap">{{ trans('support.priority') }}</th>
                <th class="whitespace-nowrap">{{ trans('support.created_by') }}</th>

            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $support)

                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{$support->supportable->name}}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ ($support->type)? getTrans($support->type->display_name, lang()) : '-' }}</td>
                        <td class="whitespace-nowrap">{{ $support->status }}</td>
                        <td class="whitespace-nowrap">{{ $support->priority }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($support->createdByUser)? $support->createdByUser->name : 'System' }}</h4>
                            <span class="text-gray-200">{{ custom_date($support->created_at) }}</span>
                        </td>

                    </tr>
                @endforeach
            @endif
            </tbody>

        </table>

    </div>

</div>

