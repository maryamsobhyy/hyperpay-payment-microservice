<ul class="scrollable__content py-2">

    <li>
        <a href="{{ route('dashboard.index') }}"
           class="menu    @if(Route::currentRouteName() == 'dashboard.index') menu--active @endif">
            <div class="menu__icon"><i data-lucide="home"></i></div>
            <div class="menu__title"> {{ trans('general.Dashboard') }} </div>
        </a>

    </li>
    {{--    <i data-lucide="chevron-down" class="menu__sub-icon transform rotate-180"></i>--}}
    <li>
        <a href="javascript:;" class="menu  @if(Route::currentRouteName() == 'lookup.index'
|| Route::currentRouteName() == 'role.index' ||
              Route::currentRouteName() == 'user.index') menu--active @endif">
            <div class="menu__icon"><i data-lucide="users"></i></div>
            <div class="menu__title">   {{trans('sidebar.userManagement')}} <i data-lucide="chevron-down"
                                                                               class="menu__sub-icon "></i></div>
        </a>
        <ul class="@if(Route::currentRouteName() == 'lookup.index'
              || Route::currentRouteName() == 'role.index'
                || Route::currentRouteName() == 'user.index'  ) menu__sub-open @endif ">

            @can('view_role')
                <li>
                    <a href="{{ route('role.index') }}"
                       class="menu @if(Route::currentRouteName() == 'role.index') menu--active @endif ">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Roles') }}  </div>
                    </a>
                </li>
            @endcan
            @can('view_user')
                <li>
                    <a href="{{ route('user.index') }}"
                       class="menu  @if(Route::currentRouteName() == 'user.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title">  {{ trans('general.Users') }} </div>
                    </a>
                </li>
            @endcan

            @can('view_lookup')
                <li>
                    <a href="{{ route('lookup.index') }}"
                       class="menu @if(Route::currentRouteName() == 'lookup.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Lookups') }} </div>
                    </a>
                </li>
            @endcan
        </ul>
    </li>
    <li>
        <a href="javascript:;" class="menu @if(Route::currentRouteName() == 'package.index'
                || Route::currentRouteName() == 'organization.index'
                || Route::currentRouteName() == 'subscription.index'  || Route::currentRouteName() == 'invoice.index')  menu--active @endif">
            <div class="menu__icon"><i data-lucide="aperture" class="block mx-auto"></i></div>
            <div class="menu__title">     {{trans('sidebar.organizationManagement')}} <i data-lucide="chevron-down"
                                                                                         class="menu__sub-icon "></i>
            </div>
        </a>

        <ul class=" @if(Route::currentRouteName() == 'package.index'
                || Route::currentRouteName() == 'organization.index'
                || Route::currentRouteName() == 'subscription.index'  || Route::currentRouteName() == 'invoice.index') menu__sub-open @endif">
            @can('view_package')
                <li>
                    <a href="{{ route('package.index') }}"
                       class="menu @if(Route::currentRouteName() == 'package.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Packages') }} </div>
                    </a>
                </li>
            @endcan
            @can('view_organization')
                <li>
                    <a href="{{ route('organization.index') }}"
                       class="menu @if(Route::currentRouteName() == 'organization.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Organizations') }}</div>
                    </a>
                </li>
            @endcan
            @can('view_subscription')
                <li>
                    <a href="{{ route('subscription.index') }}"
                       class="menu @if(Route::currentRouteName() == 'subscription.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Subscriptions') }}</div>
                    </a>
                </li>
            @endcan
            @can('view_invoice')
                <li>
                    <a href="{{ route('invoice.index') }}"
                       class="menu  @if(Route::currentRouteName() == 'invoice.index')  menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Invoices') }}</div>
                    </a>
                </li>
            @endcan

        </ul>
    </li>

    <li>
        <a href="javascript:;" class="menu @if(Route::currentRouteName() == 'support.index'|| Route::currentRouteName() == 'support-vendor.index'
                || Route::currentRouteName() == 'campaign.index'  ) menu--active @endif">
            <div class="menu__icon"><i data-lucide="headphones" class="block mx-auto"></i></div>
            <div class="menu__title">           {{trans('sidebar.contact')}}<i data-lucide="chevron-down"
                                                                               class="menu__sub-icon "></i></div>
        </a>

        <ul class=" @if(Route::currentRouteName() == 'support.index'|| Route::currentRouteName() == 'support-vendor.index'
                || Route::currentRouteName() == 'campaign.index'  ) menu__sub-open @endif">


            @can('view_support')
                <li>
                    <a href="{{ route('support.index') }}"
                       class="menu @if(Route::currentRouteName() == 'support.index')  menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Supports') }} </div>
                    </a>
                </li>
                @if(tenant('id') != null)
                    <li>
                        <a href="{{ route('support-vendor.index') }}"
                           class="menu  @if(Route::currentRouteName() == 'support-vendor.index') menu--active @endif">
                            <div class="menu__icon"><i data-lucide="activity"></i></div>
                            <div class="menu__title"> {{ trans('general.Supports') }} </div>
                        </a>
                    </li>
                @endif
            @endcan


            @if(tenant('id') == null)
                @can('view_campaign')
                    <li>
                        <a href="{{ route('campaign.index') }}"
                           class="menu @if(Route::currentRouteName() == 'campaign.index')  menu--active @endif">
                            <div class="menu__icon"><i data-lucide="activity"></i></div>
                            <div class="menu__title"> {{ trans('general.Campaign') }}</div>
                        </a>
                    </li>
                @endcan
            @endif
        </ul>
    </li>
    @if(tenant('id') != null)
        <li>
            <a href="javascript:;" class="menu @if(Route::currentRouteName() == 'group.index'|| Route::currentRouteName() == 'employee.index'
                || Route::currentRouteName() == 'entity.index' )  menu--active @endif">
                <div class="menu__icon"><i data-lucide="user-check"></i></div>
                <div class="menu__title">      {{trans('sidebar.Clients')}} <i data-lucide="chevron-down"
                                                                               class="menu__sub-icon "></i>
                </div>
            </a>

            <ul class=" @if(Route::currentRouteName() == 'group.index'|| Route::currentRouteName() == 'employee.index'
                || Route::currentRouteName() == 'entity.index') menu__sub-open @endif">
                @if(tenant('id') != null)
                    @can('view_group')
                        <li>
                            <a href="{{ route('group.index') }}"
                               class="menu @if(Route::currentRouteName() == 'group.index') menu--active @endif">
                                <div class="menu__icon"><i data-lucide="activity"></i></div>
                                <div class="menu__title"> {{ trans('general.Groups') }} </div>
                            </a>
                        </li>
                    @endcan
                @endif
                @if(tenant('id') != null)
                    @can('view_employee')
                        <li>
                            <a href="{{ route('employee.index') }}"
                               class="menu @if(Route::currentRouteName() == 'employee.index') menu--active @endif">
                                <div class="menu__icon"><i data-lucide="activity"></i></div>
                                <div class="menu__title"> {{ trans('general.Employees') }}</div>
                            </a>
                        </li>
                    @endcan
                @endif
                @if(tenant('id') != null)
                    @can('view_entity')
                        <li>
                            <a href="{{ route('entity.index') }}"
                               class="menu @if(Route::currentRouteName() == 'entity.index') menu--active @endif">
                                <div class="menu__icon"><i data-lucide="activity"></i></div>
                                <div class="menu__title"> {{ trans('general.Entities') }}</div>
                            </a>
                        </li>
                    @endcan
                @endif
                @if(tenant('id') != null)
                    @can('view_mission')
                        <li>
                            <a href="{{ route('mission.index') }}"
                               class="menu  @if(Route::currentRouteName() == 'mission.index')  menu--active @endif">
                                <div class="menu__icon"><i data-lucide="activity"></i></div>
                                <div class="menu__title"> {{ trans('general.Missions') }}</div>
                            </a>
                        </li>
                    @endcan
                @endif

            </ul>
        </li>
    @endif

    <li>
        <a href="javascript:;"
           class="menu @if(Route::currentRouteName() == 'notification_message.index'|| Route::currentRouteName() == 'notification.index')  menu--active @endif">
            <div class="menu__icon"><i data-lucide="bell" class=" mx-auto"></i></div>
            <div class="menu__title">          {{trans('sidebar.notifications')}}<i data-lucide="chevron-down"
                                                                                    class="menu__sub-icon "></i>
            </div>
        </a>

        <ul class=" @if(Route::currentRouteName() == 'notification_message.index'|| Route::currentRouteName() == 'notification.index') menu__sub-open @endif">
            @can('view_notification_message')
                <li>
                    <a href="{{ route('notification_message.index') }}"
                       class="menu @if(Route::currentRouteName() == 'notification_message.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.notification_message') }} </div>
                    </a>
                </li>
            @endcan


            @can('view_notification')
                <li>
                    <a href="{{ route('notification.index') }}"
                       class="menu @if(Route::currentRouteName() == 'notification.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.notification') }}</div>
                    </a>
                </li>
            @endcan


        </ul>
    </li>

    <li>
        <a href="javascript:;" class="menu  @if(Route::currentRouteName() == 'area.index'|| Route::currentRouteName() == 'city.index'
            || Route::currentRouteName() == 'branch.index')  menu--active @endif">
            <div class="menu__icon"><i data-lucide="map-pin" class="block mx-auto"></i></div>
            <div class="menu__title">         {{trans('sidebar.Locations')}}<i data-lucide="chevron-down"
                                                                               class="menu__sub-icon "></i>
            </div>
        </a>

        <ul class="  @if(Route::currentRouteName() == 'area.index'|| Route::currentRouteName() == 'city.index'
            || Route::currentRouteName() == 'branch.index') menu__sub-open @endif">
            @can('view_city')
                <li>
                    <a href="{{ route('city.index') }}"
                       class="menu @if(Route::currentRouteName() == 'city.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Cities') }} </div>
                    </a>
                </li>
            @endcan



            @can('view_area')
                <li>
                    <a href="{{ route('area.index') }}"
                       class="menu @if(Route::currentRouteName() == 'area.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Areas') }}</div>
                    </a>
                </li>
            @endcan
            @can('view_branch')
                <li>
                    <a href="{{ route('branch.index') }}"
                       class="menu @if(Route::currentRouteName() == 'branch.index') menu--active @endif">
                        <div class="menu__icon"><i data-lucide="activity"></i></div>
                        <div class="menu__title"> {{ trans('general.Branches') }}</div>
                    </a>
                </li>
            @endcan


        </ul>
    </li>
    @can('view_report')
        <li>
            <a href="{{ route('report.index') }}"
               class="menu @if(Route::currentRouteName() == 'report.index') menu--active @endif">
                <div class="menu__icon"><i data-lucide="file-text"></i></div>
                <div class="menu__title"> {{ trans('general.Reports') }}</div>
            </a>
        </li>
    @endcan
    @if(tenant('id') == null)
        @can('view_setting')
            <li>
                <a href="{{ route('setting.index') }}"
                   class="menu @if(Route::currentRouteName() == 'setting.index') menu--active @endif">
                    <div class="menu__icon"><i data-lucide="credit-card"></i></div>
                    <div class="menu__title"> {{ trans('general.Settings') }}</div>
                </a>
            </li>
        @endcan
    @endif

    @can('view_translation')
        <li>
            <a href="{{ route('translations.index') }}"
               class="menu @if(Route::currentRouteName() == 'translations.index') menu--active @endif">
                <div class="menu__icon"><i data-lucide="repeat" class="block mx-auto"></i></div>
                <div class="menu__title"> {{ trans('general.Translations') }}</div>
            </a>
        </li>
    @endcan


</ul>
