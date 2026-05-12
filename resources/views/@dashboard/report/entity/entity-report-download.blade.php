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
                <th class="whitespace-nowrap">{{ trans('entity.name') }}</th>
                <th class="whitespace-nowrap">{{ trans('entity.branch') }}</th>
                <th class="whitespace-nowrap">{{ trans('entity.details') }}</th>
                <th class="whitespace-nowrap">{{ trans('entity.is_active') }}</th>
                <th class="whitespace-nowrap">{{ trans('entity.created_by') }}</th>

            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $entity)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ getTrans($entity->name, lang()) }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ ($entity->branch)? getTrans($entity->branch->name, lang()) : '-' }}</td>
                        <td class="whitespace-nowrap">{{ getTrans($entity->details, lang()) }}</td>

                        <td class="whitespace-nowrap">
                            @if($entity->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('entity.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('entity.no') }}</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($entity->createdByUser)? $entity->createdByUser->name : 'System' }}</h4>
                            <span class="text-gray-200">{{ custom_date($entity->created_at) }}</span>
                        </td>


                    </tr>
                @endforeach
            @endif
            </tbody>

        </table>

    </div>

</div>

