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
                <th class="whitespace-nowrap">{{ trans('invoice.organization_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('invoice.package_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('invoice.cost') }}</th>
                <th class="whitespace-nowrap">{{ trans('invoice.vat') }}</th>
                <th class="whitespace-nowrap">{{ trans('invoice.payment_method') }}</th>
                <th class="whitespace-nowrap">{{ trans('invoice.created_at') }}</th>


            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $invoice)

                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ $invoice->organization->name }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ getTrans($invoice->package->name,lang())}}</td>
                        <td class="whitespace-nowrap">{{ $invoice->cost}}</td>
                        <td class="whitespace-nowrap">{{ $invoice->vat}}</td>
                        <td class="whitespace-nowrap">{{  isset($invoice->payment_method_type) ?  getTrans($invoice->payment_method_type->display_name,lang()) : trans('invoice.notFound')  }}</td>

                        <td class="whitespace-nowrap">{{ optional($invoice->created_at)->format('Y-m-d')}}</td>
                    </tr>

                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

