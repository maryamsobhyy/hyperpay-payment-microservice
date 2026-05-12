<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta charset="UTF-8">
<style>
    * {
        font-family: 'Amiri', serif;
    }
</style>

<h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.missionsReport') }}</h3>

<div class="intro-y box col-span-12">
    <div class="overflow-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

            </tr>
            </thead>
            <tbody>

            <tr>
                <td class="whitespace-nowrap">
                    <h4 class="text-primary"><b>{{ $data['missions']['total'] }}</b></h4>
                </td>
                <td class="whitespace-nowrap">{{ $data['missions']['new']}}</td>
                <td class="whitespace-nowrap">{{ $data['missions']['in_progress']}}</td>
                <td class="whitespace-nowrap">{{ $data['missions']['completed']}}</td>
                <td class="whitespace-nowrap">{{ $data['missions']['late']}}</td>


            </tr>
            </tbody>
        </table>
    </div>
</div>


<hr>

<h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.productivityReport') }}</h3>

<div class="intro-y box col-span-12">
    <div class="overflow-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

            </tr>
            </thead>
            <tbody>

            <tr>
                <td class="whitespace-nowrap">
                    <h4 class="text-primary"><b>{{ $data['productivity']['total'] }}</b></h4>
                </td>
                <td class="whitespace-nowrap">{{ $data['productivity']['new']}}</td>
                <td class="whitespace-nowrap">{{ $data['productivity']['in_progress']}}</td>
                <td class="whitespace-nowrap">{{ $data['productivity']['completed']}}</td>
                <td class="whitespace-nowrap">{{ $data['productivity']['late']}}</td>


            </tr>
            </tbody>
        </table>
    </div>
</div>
<hr>

<h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.violationReport') }}</h3>

<div class="intro-y box col-span-12">
    <div class="overflow-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

            </tr>
            </thead>
            <tbody>

            <tr>
                <td class="whitespace-nowrap">
                    <h4 class="text-primary"><b>{{ $data['violations']['total'] }}</b></h4>
                </td>
                <td class="whitespace-nowrap">{{ $data['violations']['new']}}</td>
                <td class="whitespace-nowrap">{{ $data['violations']['in_progress']}}</td>
                <td class="whitespace-nowrap">{{ $data['violations']['completed']}}</td>
                <td class="whitespace-nowrap">{{ $data['violations']['late']}}</td>


            </tr>
            </tbody>
        </table>
    </div>
</div><hr>

<h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.notesReport') }}</h3>

<div class="intro-y box col-span-12">
    <div class="overflow-auto">
        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

            </tr>
            </thead>
            <tbody>

            <tr>
                <td class="whitespace-nowrap">
                    <h4 class="text-primary"><b>{{ $data['notes']['total'] }}</b></h4>
                </td>
                <td class="whitespace-nowrap">{{ $data['notes']['new']}}</td>
                <td class="whitespace-nowrap">{{ $data['notes']['in_progress']}}</td>
                <td class="whitespace-nowrap">{{ $data['notes']['completed']}}</td>
                <td class="whitespace-nowrap">{{ $data['notes']['late']}}</td>


            </tr>
            </tbody>
        </table>
    </div>
</div>
