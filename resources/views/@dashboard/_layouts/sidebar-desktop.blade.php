<ul>
    <li>
        <a href="{{ route('dashboard.index') }}"
           class="side-menu preloader_link @if(Route::currentRouteName() == 'dashboard.index') side-menu--active @endif">
            <div class="side-menu__icon"><i data-lucide="home"></i></div>
            <div class="side-menu__title"> {{ trans('general.Dashboard') }} </div>
        </a>
    </li>


    <li>
        <a href="javascript:;html" class="side-menu
        @if(Route::currentRouteName() == 'lookup.index'
|| Route::currentRouteName() == 'role.index' ||
              Route::currentRouteName() == 'user.index') side-menu--active @endif ">
            <div class="side-menu__icon"><i data-lucide="users"></i></div>
            <div class="side-menu__title">
                {{trans('sidebar.userManagement')}}
                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
            </div>
        </a>


        <ul class=" @if(Route::currentRouteName() == 'lookup.index'
              || Route::currentRouteName() == 'role.index'
                || Route::currentRouteName() == 'user.index'  ) side-menu__sub-open @endif ">


            @can('view_role')

                <li>
                    <a href="{{ route('role.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'role.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Roles') }} </div>
                    </a>
                </li>
            @endcan
            @can('view_user')
                <li>
                    <a href="{{ route('user.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'user.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Users') }} </div>
                    </a>
                </li>
            @endcan

            @can('view_lookup')
                <li>
                    <a href="{{ route('lookup.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'lookup.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Lookups') }} </div>
                    </a>
                </li>
            @endcan

        </ul>
    </li>


    <li>
        <a href="javascript:;html" class="side-menu
        @if(Route::currentRouteName() == 'package.index'
                || Route::currentRouteName() == 'organization.index'
                || Route::currentRouteName() == 'subscription.index'  || Route::currentRouteName() == 'invoice.index') side-menu--active @endif ">
            <div class="side-menu__icon"><i data-lucide="aperture" class="block mx-auto"></i></div>
            <div class="side-menu__title">

                {{trans('sidebar.organizationManagement')}}

                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
            </div>
        </a>
        <ul class=" @if(Route::currentRouteName() == 'package.index'
                || Route::currentRouteName() == 'organization.index'
                || Route::currentRouteName() == 'subscription.index'  || Route::currentRouteName() == 'invoice.index') side-menu__sub-open @endif ">


            {{--        @if(tenant('id') == null)--}}
            @can('view_package')
                <li>
                    <a href="{{ route('package.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'package.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Packages') }} </div>
                    </a>
                </li>
            @endcan
            {{--        @endif--}}
            @can('view_organization')
                <li>
                    <a href="{{ route('organization.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'organization.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Organizations') }} </div>
                    </a>
                </li>
            @endcan

            @can('view_subscription')
                <li>
                    <a href="{{ route('subscription.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'subscription.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Subscriptions') }} </div>
                    </a>
                </li>
            @endcan

            @can('view_invoice')
                <li>
                    <a href="{{ route('invoice.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'invoice.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Invoices') }} </div>
                    </a>
                </li>
            @endcan

        </ul>
    </li>


{{--    <li>--}}
{{--        <a href="javascript:;html" class="side-menu--}}
{{--        @if(Route::currentRouteName() == 'project.index' ) side-menu--active @endif ">--}}
{{--            <div class="side-menu__icon"><i data-lucide="headphones" class="block mx-auto"></i></div>--}}
{{--            <div class="side-menu__title">--}}
{{--                {{trans('project.title')}}--}}
{{--                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>--}}
{{--            </div>--}}
{{--        </a>--}}
{{--        <ul class="@if(Route::currentRouteName() == 'project.index'  ) side-menu__sub-open @endif">--}}


{{--                <li>--}}
{{--                    <a href="{{ route('project.index') }}"--}}
{{--                       class="side-menu preloader_link @if(Route::currentRouteName() == 'project.index') side-menu--active @endif">--}}
{{--                        <div class="side-menu__icon"></div>--}}
{{--                        <div class="side-menu__title"> {{ trans('project.title') }} </div>--}}
{{--                    </a>--}}
{{--                </li>--}}

{{--        </ul>--}}
{{--    </li>--}}



    <li>
        <a href="javascript:;html" class="side-menu
        @if(Route::currentRouteName() == 'support.index'|| Route::currentRouteName() == 'support-vendor.index'
                || Route::currentRouteName() == 'campaign.index'  ) side-menu--active @endif ">
            <div class="side-menu__icon"><i data-lucide="headphones" class="block mx-auto"></i></div>
            <div class="side-menu__title">
                {{trans('sidebar.contact')}}
                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
            </div>
        </a>
        <ul class="@if(Route::currentRouteName() == 'support.index'|| Route::currentRouteName() == 'support-vendor.index'
                || Route::currentRouteName() == 'campaign.index'  ) side-menu__sub-open @endif">

            @can('view_support')
                <li>
                    <a href="{{ route('support.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'support.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Supports') }} </div>
                    </a>
                </li>
                @if(tenant('id') != null)
                    <li>
                        <a href="{{ route('support-vendor.index') }}"
                           class="side-menu preloader_link @if(Route::currentRouteName() == 'support-vendor.index') side-menu--active @endif">
                            <div class="side-menu__icon"></div>
                            <div class="side-menu__title"> {{ trans('general.Supports Vendor') }} </div>
                        </a>
                    </li>
                @endif
            @endcan

            <li>
                <a href="{{ route('campaign.index') }}"
                    class="side-menu preloader_link @if(Route::currentRouteName() == 'campaign.index') side-menu--active @endif">
                    <div class="side-menu__icon"></div>
                    <div class="side-menu__title"> {{ trans('general.Campaign') }} </div>
                </a>
            </li>

            {{--        @if(tenant('id') == null)--}}
            {{--            @can('view_ad')--}}
            {{--                <li>--}}
            {{--                    <a href="{{ route('ad.index') }}"--}}
            {{--                       class="side-menu preloader_link @if(Route::currentRouteName() == 'ad.index') side-menu--active @endif">--}}
            {{--                        <div class="side-menu__icon"></div>--}}
            {{--                        <div class="side-menu__title"> {{ trans('general.Ads_Manager') }} </div>--}}
            {{--                    </a>--}}
            {{--                </li>--}}
            {{--            @endcan--}}
            {{--        @endif--}}
        </ul>
    </li>
    @if(tenant('id') != null)
        <li>
            <a href="javascript:;html" class="side-menu
        @if(Route::currentRouteName() == 'group.index'|| Route::currentRouteName() == 'employee.index'
                || Route::currentRouteName() == 'entity.index' || Route::currentRouteName() == 'checklist.index' || Route::currentRouteName() == 'mission.index') side-menu--active @endif ">
                <div class="side-menu__icon"><i data-lucide="user-check"></i></div>
                <div class="side-menu__title">
                    {{trans('sidebar.Clients')}}
                    <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
                </div>
            </a>
            <ul class="@if(Route::currentRouteName() == 'group.index'|| Route::currentRouteName() == 'employee.index'
                || Route::currentRouteName() == 'entity.index' || Route::currentRouteName() == 'mission.index') side-menu__sub-open @endif">


                @if(tenant('id') != null)
                    {{--        @can('view_group')--}}
                    <li>
                        <a href="{{ route('group.index') }}"
                           class="side-menu preloader_link @if(Route::currentRouteName() == 'group.index') side-menu--active @endif">
                            <div class="side-menu__icon"></div>
                            <div class="side-menu__title"> {{ trans('general.Groups') }} </div>
                        </a>
                    </li>
                    {{--        @endcan--}}
                @endif

                @if(tenant('id') != null)
                    @can('view_employee')
                        <li>
                            <a href="{{ route('employee.index') }}"
                               class="side-menu preloader_link @if(Route::currentRouteName() == 'employee.index') side-menu--active @endif">
                                <div class="side-menu__icon"></div>
                                <div class="side-menu__title"> {{ trans('general.Employees') }} </div>
                            </a>
                        </li>
                    @endcan
                @endif


                @if(tenant('id') != null)
                    @can('view_entity')
                        <li>
                            <a href="{{ route('entity.index') }}"
                               class="side-menu preloader_link @if(Route::currentRouteName() == 'entity.index') side-menu--active @endif">
                                <div class="side-menu__icon"></div>
                                <div class="side-menu__title"> {{ trans('general.Entities') }} </div>
                            </a>
                        </li>
                    @endcan
                @endif

                @if(tenant('id') != null)
                            @can('view_mission')
                    <li>
                        <a href="{{ route('mission.index') }}"
                           class="side-menu preloader_link @if(Route::currentRouteName() == 'mission.index') side-menu--active @endif">
                            <div class="side-menu__icon"></div>
                            <div class="side-menu__title"> {{ trans('general.Missions') }} </div>
                        </a>
                    </li>
                            @endcan
                @endif
                    @if(tenant('id') != null)
                        @can('view_checklist')
                            <li>
                                <a href="{{ route('checklist.index') }}"
                                   class="side-menu preloader_link @if(Route::currentRouteName() == 'checklist.index') side-menu--active @endif">
                                    <div class="side-menu__icon"></div>
                                    <div class="side-menu__title"> {{ trans('general.Checklist') }} </div>
                                </a>
                            </li>
                        @endcan
                    @endif
            </ul>
        </li>

    @endif
    <li>
        <a href="javascript:;html" class="side-menu
        @if(Route::currentRouteName() == 'notification_message.index'|| Route::currentRouteName() == 'notification.index') side-menu--active @endif ">
            <div class="side-menu__icon"><i data-lucide="bell" class=" mx-auto"></i></div>
            <div class="side-menu__title">
                {{trans('sidebar.notifications')}}
                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
            </div>
        </a>
        <ul class="">

            @can('view_notification_message')
                <li>
                    <a href="{{ route('notification_message.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'notification_message.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.notification_message') }} </div>
                    </a>
                </li>

            @endcan
            @can('view_notification')
                <li>
                    <a href="{{ route('notification.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'notification.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.notification') }} </div>
                    </a>
                </li>
            @endcan

        </ul>
    </li>


    <li>
        <a href="javascript:;html" class="side-menu
         @if(Route::currentRouteName() == 'area.index'|| Route::currentRouteName() == 'city.index'
            || Route::currentRouteName() == 'branch.index') side-menu--active @endif">
            <div class="side-menu__icon"><i data-lucide="map-pin" class="block mx-auto"></i></div>
            <div class="side-menu__title">
                {{trans('sidebar.Locations')}}
                <div class="side-menu__sub-icon "><i data-lucide="chevron-down"></i></div>
            </div>
        </a>
        <ul class="">
            @can('view_city')
                <li>
                    <a href="{{ route('city.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'city.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Areas') }} </div>
                    </a>
                </li>
            @endcan
            @can('view_area')
                <li>
                    <a href="{{ route('area.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'area.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Cities') }} </div>
                    </a>
                </li>
            @endcan
            @can('view_branch')
                <li>
                    <a href="{{ route('branch.index') }}"
                       class="side-menu preloader_link @if(Route::currentRouteName() == 'branch.index') side-menu--active @endif">
                        <div class="side-menu__icon"></div>
                        <div class="side-menu__title"> {{ trans('general.Branches') }} </div>
                    </a>
                </li>
            @endcan


        </ul>
    </li>

    @if(tenant('id') == null)
        @can('view_transactions')
            <li>
                <a href="{{ route('transaction.index') }}"
                   class="side-menu preloader_link @if(Route::currentRouteName() == 'transaction.index')side-menu--active @endif">
                    <div class="side-menu__icon"><i data-lucide="file-text"></i></div>
                    <div class="side-menu__title"> {{ trans('general.TransactionLogs') }} </div>
                </a>
            </li>
        @endcan
    @endif
    @can('view_report')
        <li>
            <a href="{{ route('report.index') }}"
               class="side-menu preloader_link @if(Route::currentRouteName() == 'report.index') side-menu--active @endif">
                <div class="side-menu__icon"><i data-lucide="file-text"></i></div>
                <div class="side-menu__title"> {{ trans('general.Reports') }} </div>
            </a>
        </li>
    @endcan

{{--    @if(tenant('id') == null)--}}
        @can('view_setting')
            <li>
                <a href="{{ route('setting.index') }}"
                   class="side-menu preloader_link @if(Route::currentRouteName() == 'setting.index') side-menu--active @endif">
                    <div class="side-menu__icon"><i data-lucide="credit-card"></i></div>
                    <div class="side-menu__title"> {{ trans('general.Settings') }} </div>
                </a>
            </li>
        @endcan
{{--    @endif--}}
    @if(tenant('id') == null)
        @can('view_translation')
            <li>
                <a href="{{ route('translations.index') }}"
                   class="side-menu preloader_link @if(Route::currentRouteName() == 'translations.index') side-menu--active @endif">

                    <div class="side-menu__icon"><i data-lucide="repeat" class="block mx-auto"></i></div>
                    <div class="side-menu__title"> {{ trans('general.Translations') }} </div>
                </a>
            </li>
        @endcan
    @endif
</ul>
