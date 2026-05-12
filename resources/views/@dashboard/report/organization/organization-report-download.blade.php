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
                <th class="whitespace-nowrap">{{ trans('organization.name') }}</th>
                <th class="whitespace-nowrap">{{ trans('organization.domain') }}</th>
                <th class="whitespace-nowrap">{{ trans('organization.email') }}</th>
                <th class="whitespace-nowrap">{{ trans('organization.phone') }}</th>
                <th class="whitespace-nowrap">{{ trans('organization.organization_type') }}</th>
                <th class="whitespace-nowrap">{{ trans('organization.code') }}</th>

                <th class="whitespace-nowrap">{{ trans('organization.is_active') }}</th>


            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $organization)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ ($organization->name) }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b><a
                                        href="http://{{$organization->domain ??""}}">{{  $organization->domain ?? "" }}</a></b>
                            </h4>
                        </td>
                        <td class="whitespace-nowrap">{{ $organization->email }}</td>
                        <td class="whitespace-nowrap">{{ $organization->phone }}</td>

                        <td class="whitespace-nowrap">{{ ($organization->organizationType)? getTrans($organization->organizationType->display_name, lang()) : '-' }}</td>
                        <td class="whitespace-nowrap">{{ $organization->code }}</td>


                        <td class="whitespace-nowrap">
                            @if($organization->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('organization.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('organization.no') }}</span>
                            @endif
                        </td>


                    </tr>
                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

