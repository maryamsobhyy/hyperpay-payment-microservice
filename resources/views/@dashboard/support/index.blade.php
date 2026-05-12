@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('support.title') }}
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
                                           href="{{ route('support.index') }}">{{ trans('general.Supports') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')


    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Supports') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
{{--                        <a href="{{ route('support.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">--}}
{{--                            {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>--}}
{{--                        </a>--}}
            <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#new-order-modal"
               class="btn btn-primary shadow-md mr-2">{{ trans('support.new_ticket') }}</a>
        </div>

    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.support.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('support.owner') }}</th>
                    <th class="whitespace-nowrap">{{ trans('support.type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('support.status') }}</th>
                    <th class="whitespace-nowrap">{{ trans('support.priority') }}</th>

                    <th class="whitespace-nowrap">{{ trans('support.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('support.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>


                @if(count($data['supports']) > 0)
                    @foreach($data['supports'] as $key => $support)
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

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($support->updatedByUser)? $support->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($support->updatedByUser)? custom_date($support->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li><a href="{{ route('support.show', [$support->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>

                                            <li><a href="{{ route('support.destroy', [$support->uuid]) }}"
                                                   class="dropdown-item confirm-delete"> <i data-lucide="trash-2"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }}
                                                </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9"
                            class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $data['supports']->links() }}
    </div>

    <!-- BEGIN: New Order Modal -->
    <div id="new-order-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">
                        {{trans('support.new_ticket')}}
                    </h2>
                </div>
                <form method="post" action="{{route('support.store')}}">
                    @csrf

                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                        <div class="col-span-12">
                            <label for="organization_id"  class="form-label">{{trans('support.owner')}}</label>
                            <span class="asterisk" style="color: red;"> * </span>
                            <select name="organization_id" class="tom-select w-full form-control @error('organization_id') border-danger @enderror" required id="organization_id">
                                <option value="">{{trans('general.Chose')}}</option>
                                @foreach($organizations as $user)
                                    <option value="{{ $user->uuid }}">{{ $user->name }}</option>
                                @endforeach
                            </select>

                            @error('organization_id')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-span-12">
                            <label for="support_type_id"  class="form-label">{{trans('support.type')}}</label>
                            <span class="asterisk" style="color: red;"> * </span>
                            <select name="support_type_id" class="tom-select w-full form-control @error('support_type_id') border-danger @enderror" required id="support_type_id">
                                <option value="">{{trans('general.Chose')}}</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->uuid }}">{{getTrans( $type->display_name,lang()) }}</option>
                                @endforeach
                            </select>

                            @error('support_type_id')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label">{{trans('support.title')}}</label>
                            <span class="asterisk" style="color: red;"> * </span>
                            <input id="pos-form-3" type="text" name="title" class="form-control flex-1">
                        </div>
                        <div class="col-span-12">
                            <label for="pos-form-3" class="form-label">{{trans('support.body')}}</label>
                            <span class="asterisk" style="color: red;"> * </span>
                            <textarea id="pos-form-3" type="text" name="body" class="form-control flex-1"></textarea>

                        </div>
                        <div class="col-span-12">
                            <label for="priority"  class="form-label">{{trans('support.priority')}}</label>
                            <span class="asterisk" style="color: red;"> * </span>
                            <select name="priority" class="tom-select w-full form-control @error('priority') border-danger @enderror" required id="priority">
                                <option value="">{{trans('general.Chose')}}</option>
                                @foreach($priorities as $priority)
                                    <option value="{{ $priority }}">{{$priority}}</option>
                                @endforeach
                            </select>

                            @error('priority')
                            <div class="text-danger mt-2">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-32 mr-1">
                            {{trans('general.Cancel')}}
                        </button>
                        <button type="submit"  class="btn btn-primary ">{{trans('support.createTicket')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection
