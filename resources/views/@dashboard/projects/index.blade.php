@extends('@dashboard._layouts.master')

@section('title')
    {{trans('project.title')}}
@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
@endsection

@section('head')

@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('project.index') }}">{{trans('project.title')}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{trans('project.title')}}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <a href="{{ route('project.granttChart') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
               >Grantt Chart
            </a>
            <a href="{{ route('project.calendar') }}"
                    class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
                  >Calender
            </a>
            <a href="{{ route('project.setting') }}"
                    class="preloader_link btn btn-primary shadow-md mr-2 tooltip"
                   >Setting
            </a>
        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.projects.search_form')

    </div>


    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>

                    <th style="background-color: lightgrey" class="whitespace-nowrap">Project Name</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Task Name</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Department</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Start Date</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Due Date</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">How Many Days?</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Task Status</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Task Warning</th>
                    <th style="background-color: lightgrey" class="whitespace-nowrap">Notes[Optional]</th>

                </tr>
                </thead>
                <tbody>


                <tr>
                    <td>Zan</td>
                    <td>Email Task</td>
                    <td>Development</td>
                    <td>01/01/2024</td>
                    <td>02/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>
                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Load Survey</td>
                    <td>Operations</td>
                    <td>02/01/2024</td>
                    <td>03/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Hire Procurement Engineering Consultancy firm</td>
                    <td>Operations</td>
                    <td>03/01/2024</td>
                    <td>04/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Procurement strategy implementation</td>
                    <td>Operations</td>
                    <td>04/01/2024</td>
                    <td>05/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Conduct staff training</td>
                    <td>Operations</td>
                    <td>05/01/2024</td>
                    <td>06/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Manage the stores</td>
                    <td>Operations</td>
                    <td>06/01/2024</td>
                    <td>07/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Obtain the design</td>
                    <td>Operations</td>
                    <td>07/01/2024</td>
                    <td>08/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Overhaul Project Financial Model</td>
                    <td>Operations</td>
                    <td>08/01/2024</td>
                    <td>09/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Identify Project variables</td>
                    <td>Commercial</td>
                    <td>09/01/2024</td>
                    <td>10/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Prepare Project scenarios</td>
                    <td>Commercial</td>
                    <td>10/01/2024</td>
                    <td>11/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Monitoring product launch</td>
                    <td>Commercial</td>
                    <td>11/01/2024</td>
                    <td>12/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Creating a project brief for Engineering Consultants</td>
                    <td>Development</td>
                    <td>12/01/2024</td>
                    <td>13/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Procurement Engineering Consultants</td>
                    <td>Development</td>
                    <td>13/01/2024</td>
                    <td>14/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Conducting a site survey</td>
                    <td>Procurement</td>
                    <td>14/01/2024</td>
                    <td>15/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Fixing an employee's computer</td>
                    <td>Procurement</td>
                    <td>15/01/2024</td>
                    <td>16/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Authoring the employee survey through BuildIt website</td>
                    <td>Procurement</td>
                    <td>16/01/2024</td>
                    <td>17/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Creating the budget design</td>
                    <td>CEO</td>
                    <td>17/01/2024</td>
                    <td>18/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Processing design reports</td>
                    <td>Development</td>
                    <td>18/01/2024</td>
                    <td>19/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Creating a backing pattern</td>
                    <td>Development</td>
                    <td>19/01/2024</td>
                    <td>20/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Marketing Plan</td>
                    <td>Development</td>
                    <td>20/01/2024</td>
                    <td>21/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Creating SRS for the Campaign</td>
                    <td>Procurement</td>
                    <td>21/01/2024</td>
                    <td>22/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Procurement Engineering Consultants (change management for approach)</td>
                    <td>Procurement</td>
                    <td>22/01/2024</td>
                    <td>23/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Engineering Construction Technical Timesheet</td>
                    <td>Procurement</td>
                    <td>23/01/2024</td>
                    <td>24/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Resequencing Work requirements for growth</td>
                    <td>Marketing</td>
                    <td>24/01/2024</td>
                    <td>25/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Fixing an employee's laptop</td>
                    <td>Marketing</td>
                    <td>25/01/2024</td>
                    <td>26/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Training on materials</td>
                    <td>Marketing</td>
                    <td>26/01/2024</td>
                    <td>27/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Marketing sales plan and strategy</td>
                    <td>Marketing</td>
                    <td>27/01/2024</td>
                    <td>28/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Conduct business analysis</td>
                    <td>Commercial</td>
                    <td>28/01/2024</td>
                    <td>29/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Creating use cases and mockups</td>
                    <td>Commercial</td>
                    <td>29/01/2024</td>
                    <td>30/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>
                <tr>
                    <td>Zan</td>
                    <td>Marketing strategy</td>
                    <td>Commercial</td>
                    <td>30/01/2024</td>
                    <td>31/01/2024</td>
                    <td>1</td>
                    <td>Not Done</td>
                    <td>100</td>
                    <td>------</td>

                </tr>

                </tbody>
            </table>
        </div>
    </div>

@endsection

