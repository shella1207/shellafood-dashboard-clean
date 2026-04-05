<div id="sidebarMain" class="d-none">
    <aside class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered">
        <div class="navbar-vertical-container">
            <div class="navbar-brand-wrapper justify-content-between">
                @php($store_logo = \App\Models\BusinessSetting::where(['key' => 'logo'])->first())
                <a class="navbar-brand" href="{{ route('admin.portallogistice.list') }}" aria-label="Portal Logistice">
                    <img class="navbar-brand-logo initial--36 onerror-image"
                         data-onerror-image="{{ asset('public/assets/admin/img/160x160/img2.jpg') }}"
                         src="{{ App\Shared\Helpers\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public', 'favicon') }}"
                         alt="Logo">
                    <img class="navbar-brand-logo-mini initial--36 onerror-image"
                         data-onerror-image="{{ asset('public/assets/admin/img/160x160/img2.jpg') }}"
                         src="{{ App\Shared\Helpers\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public', 'favicon') }}"
                         alt="Logo">
                </a>

                <button type="button" class="js-navbar-vertical-aside-toggle-invoker navbar-vertical-aside-toggle btn btn-icon btn-xs btn-ghost-dark">
                    <i class="tio-clear tio-lg"></i>
                </button>
            </div>

            <div class="navbar-vertical-content bg--005555" id="navbar-vertical-content">
                <form autocomplete="off" class="sidebar--search-form">
                    <div class="search--form-group">
                        <button type="button" class="btn"><i class="tio-search"></i></button>
                        <input autocomplete="false" name="qq" type="text" class="form-control form--control"
                               placeholder="{{ translate('Search Menu...') }}" id="search">
                        <div id="search-suggestions" class="flex-wrap mt-1"></div>
                    </div>
                </form>

                <ul class="navbar-nav navbar-nav-lg nav-tabs">
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/portal-logistice/list') ? 'show active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                           href="{{ route('admin.portallogistice.list') }}"
                           title="{{ translate('messages.PortalLogistice') }}">
                            <i class="tio-home-vs-1-outlined nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{ translate('messages.PortalLogistice') }}
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <small class="nav-subtitle" title="{{ translate('messages.PortalLogistice_management') }}">
                            {{ translate('messages.PortalLogistice_management') }}
                        </small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li>

                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/portal-logistice/list') || Request::is('admin/portal-logistice/view/*') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                           href="{{ route('admin.portallogistice.list') }}"
                           title="{{ translate('messages.portallogistice_list') }}">
                            <span class="tio-layout nav-icon"></span>
                            <span class="text-truncate">{{ translate('messages.PortalLogistice') }} {{ translate('list') }}</span>
                        </a>
                    </li>

                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/portal-logistice/create') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                           href="{{ route('admin.portallogistice.create') }}"
                           title="{{ translate('messages.add_new_investor') }}">
                            <span class="tio-add-circle nav-icon"></span>
                            <span class="text-truncate">{{ translate('messages.add_new_investor') }}</span>
                        </a>
                    </li>

                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/portal-logistice/contract-settings') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                           href="{{ route('admin.portallogistice.contract-settings') }}"
                           title="{{ translate('messages.settings') }}">
                            <span class="tio-settings nav-icon"></span>
                            <span class="text-truncate">{{ translate('messages.settings') }}</span>
                        </a>
                    </li>

                    <li class="navbar-vertical-aside-has-menu {{ Request::is('admin/portal-logistice/nafath-request*') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                           title="{{ translate('messages.Nafath Request') }}">
                            <i class="tio-wallet nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{ translate('messages.nafath_requests') }}
                            </span>
                        </a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub"
                            style="display: {{ Request::is('admin/portal-logistice/nafath-request*') ? 'block' : 'none' }}">
                            <li class="nav-item {{ Request::is('admin/portal-logistice/nafath-request') && request('status') == 'all' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.portallogistice.nafath-requests', ['status' => 'all']) }}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{ translate('messages.all') }}</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/portal-logistice/nafath-request') && request('status') == 'pending' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.portallogistice.nafath-requests', ['status' => 'pending']) }}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{ translate('messages.pending') }}</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/portal-logistice/nafath-request') && request('status') == 'approved' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.portallogistice.nafath-requests', ['status' => 'approved']) }}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{ translate('messages.approved') }}</span>
                                </a>
                            </li>
                            <li class="nav-item {{ Request::is('admin/portal-logistice/nafath-request') && request('status') == 'failed' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('admin.portallogistice.nafath-requests', ['status' => 'failed']) }}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{ translate('messages.failed') }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
</div>
