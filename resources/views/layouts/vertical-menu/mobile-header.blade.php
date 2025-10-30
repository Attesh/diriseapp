<!-- Mobile Header -->
                <div class="mobile-header">
                    <div class="container-fluid">
                        <div class="d-flex">
                            <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-toggle="sidebar" href="#"></a><!-- sidebar-toggle-->
                            <a class="header-brand" href="{{ url('home') }}">
                                <img src="{{URL::asset('assets/images/brand/dirise_logo.png')}}" class="header-brand-img desktop-logo mobile-light" alt="logo">
                            </a>
                            <div class="d-flex order-lg-2 ml-auto header-right-icons">
                                <div class="dropdown profile-1">
                                    <div class="sidebar-navs">
                                        <ul class="nav  nav-pills-circle" style="justify-content: center;">
                                            <li class="nav-item" data-toggle="tooltip" data-placement="top" title="Settings">
                                                <a class="nav-link text-center m-2"
                                                    href=" @if(Auth::user()->roles->first()->title=='Vendor') {{ url('dashboard/vendorsetting') }} @else {{ route('dashboard.settings.index') }} @endif">
                                                    <i class="fe fe-settings"></i>
                                                </a>
                                            </li>
                                            <li>
                                            </li>
                                            <li class="nav-item" data-toggle="tooltip" data-placement="top" title="Logout">
                                                <a href="{{ url('vendor-logout') }}" class="nav-link text-center m-2" onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                
                                                    <i class="fe fe-power"></i>
                                                </a>
                                                <form id="logout-form" action="{{ url('vendor-logout') }}" method="GET" class="d-none">
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                               <!-- SIDE-MENU -->
                            </div>
                        </div>
                    </div>
                </div>
<!-- /Mobile Header -->
