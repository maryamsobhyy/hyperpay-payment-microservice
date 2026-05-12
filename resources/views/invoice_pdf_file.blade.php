<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

    <title>Document</title>
    <style>
        * {
            font-family: arial;
            margin: 0;
            padding: 0;

        }

        body {
            padding: 40px;
            font-family: 'Almarai', sans-serif;
            text-align: left;
            direction: ltr;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: end;
        }

        .logo {
        }

        .logo svg {
            width: 110px;
            height: 110px;
        }

        .list {
        }

        .list ul {
            list-style: none;
            padding: 0;
            margin: 0;
            max-width: 250px;
        }

        .list ul li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .list ul li svg {
            fill: #1f2a3c;;
            width: 20px;
            height: 20px;

        }

        .list ul li span {
            margin-left: 10px;
            color: #1f2a3c;;
            font-size: 16px;

        }

        .loc svg {
            width: 40px !important;
            height: 40px !important;
        }

        .nunber-d {
        }

        .nunber-d p {
            color: #1f2a3c;;
            text-align: center;
        }

        .table-1 {
            margin: 20px 0;
            /* direction: rtl;
            text-align: right; */
        }

        .table-1 table {
            width: 100%;
            text-transform: capitalize;

        }

        th {
            text-transform: capitalize;

        }

        .table-1 tbody {
        }

        .table-1 tbody tr {
            border: 0px solid #1f2a3c;;

        }

        .table-1 tbody tr td {
            text-transform: capitalize;
            padding: 4px;
            border: 0px solid #1f2a3c;;
            font-weight: bold;
        }

        .table2 {
            border: 0px solid #1f2a3c;;
            /* direction: rtl;
            text-align: right;  */
        }

        .table2 table {
            width: 100%;
            border: 0px solid #1f2a3c;;
            min-height: 110px;
            border-collapse: collapse;
        }

        .table2 table tr {
            border: 0px solid #1f2a3c;;
            height: 40px;
        }

        .table2 table tr th {
            padding: 10px;
            border-bottom: 2px solid #e5e7eb;
            text-align: center;

        }

        .table2 table tr td {
            border: 0px solid #1f2a3c;;
            text-align: center;
        }

        .table2 table tfoot {
            width: 100%;
        }

        .table2 table tfoot td {
            text-align: right;
            padding: 10px;
        }

        .footer {
            padding: 15px;
            text-align: right;
            direction: rtl;
        }

        .footer h5 {
            color: red;
            font-weight: bold;
            font-size: 18px;
        }

        .footer ul {
            padding: 0 20px;
        }

        .footer ul li {
        }

        * {
            text-transform: capitalize;
        }

        .list-t li {
            display: flex;
            width: 200px;
            justify-content: space-between;
        }

        .list-t li p {
        }

        .list-t li span {
            width: 140px;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="table2">
    <table>

        <tbody>
        <tr>
            <td>
                <div class="" style="float: left; text-align: left">

                    <div style="font-weight: bold; color: #1f41af ; list-style: none !important;">
                        <h2>invoices </h2>

                    </div>
                    <div style="font-weight: bold;">
                        <span style="color: #000">invoices NO : # {{$invoice->id}} </span>

                    </div>

                    <div style="font-weight: bold;">
                        <span
                            style="color: #000">invoices Date : {{\Carbon\Carbon::parse($invoice->created_at)->toDateString()}} </span>

                    </div>


                </div>

            </td>
            <td>
                <div class="logo">
                            <span style="margin-bottom:15px; display: block; text-align:center">

                                <img width="100" src="https://i.ibb.co/WHN1nL7/I-do-logo-gradient.png" alt="">

                            </span>
                    <div class="nunber-d">

                        <p class="bold">Tax number
                            {{DB::connection('mysql')->table('settings')->where('name','tax_number')->first() ? DB::connection('mysql')->table('settings')->where('name','tax_number')->first()->value  : '' }}</p>
                    </div>
                </div>
            </td>

        </tr>
        </tbody>

    </table>
</div>
<div class="table-1">
    <table>
        <tbody>
        <tr>
            <td> Client Details</td>
        </tr>
        <tr>
            <td> Company Name : {{\App\Models\Organization::first()->name}}</td>
        </tr>
        <tr>
            <td> Company Email : {{\App\Models\Organization::first()->email}}</td>
        </tr>

        </tbody>
    </table>
</div>
<div class="table2">
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Package name</th>
            <th>Start date</th>
            <th>End date</th>
            <th>no. days</th>
            <th>price</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>1</td>

            <td>{{getTrans($invoice->package->name,'ar')}}</td>
            <td>{{\Carbon\Carbon::parse($invoice->start_date)->toDateString()}}</td>
            <td>{{\Carbon\Carbon::parse($invoice->end_date)->toDateString()}}</td>
            <td>{{$invoice->employee_count}}</td>
            <td>{{$invoice->package_cost}}</td>
        </tr>
        </tbody>

    </table>
</div>


<div class="table2" style="margin-top:40px">
    <table>

        <tbody>
        <tr>
            <td style="text-align:left">
                <div class="logo">
                    {!! $qr !!}
                </div>
            </td>
            <td>
                <div class="list list-t" style="    float: right;">
                    <div style="">
                        <div style="font-weight: bold;">
                            <span>total price : {{$invoice->cost}} $ </span>

                        </div>
                        <div style="font-weight: bold;">
                            <span>vat  : {{$invoice->vat}} $  </span>

                        </div>


                    </div>
                </div>
            </td>

        </tr>
        </tbody>

    </table>
</div>


</body>
</html>
