<!--APP-SIDEBAR-->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="side-header">
        @php
            $data = App\Models\Setting::pluck('value','name');
        @endphp
        <a class="header-brand1" href="{{ url('/' . $page='home') }}">
            <img src="{{URL::asset('assets/images/brand/logo.png')}}" class="header-brand-img desktop-logo" alt="logo">
            <img src="{{URL::asset('assets/images/brand/logo-1.png')}}" class="header-brand-img toggle-logo" alt="logo">
            <img src="{{URL::asset('assets/images/brand/logo-2.png')}}" class="header-brand-img light-logo" alt="logo">
            {{-- <img src="{{URL::asset('assets/images/brand/dirise_logo.png')}}" class="header-brand-img light-logo1" alt="logo"> --}}
            <img src="{{URL::asset('images/logo/'.$data['logo'])}}" class="header-brand-img light-logo1" alt="logo">
        </a><!-- LOGO -->
        <a aria-label="Hide Sidebar" class="app-sidebar__toggle ml-auto" data-toggle="sidebar" href="#"></a>
        <!-- sidebar-toggle-->
    </div>
    <div class="app-sidebar__user">
        <div class="dropdown user-pro-body text-center">
            <div class="user-pic">
                <img src="{{url('/images/Admin-Profile.png')}}" alt="user-img" class="avatar-xl rounded-circle">
            </div>
            <div class="user-info">
                <h6 class=" mb-0 text-dark">{{ (Auth::user()->first_name) ?? 'Vendor Account' }}</h6>
                {{-- <span class="text-muted app-sidebar__user-name text-sm">{{ Auth::user()->roles->contains('id', '3')}}</span> --}}
                {{-- <span class="text-muted app-sidebar__user-name text-sm">{{ Auth::user()->roles->where('id', 3)->first()->title ?? 'Default Role Title' }}</span> --}}
                <span class="text-muted app-sidebar__user-name text-sm">{{ Auth::user()->roles->count() > 1 ? (Auth::user()->roles->contains(3) ? 'Vendor' : Auth::user()->roles->first()->title) : Auth::user()->roles->first()->title}}</span>

            </div>
        </div>
    </div>
    <div class="sidebar-navs">
        <ul class="nav  nav-pills-circle" style="justify-content: center;">
            <li class="nav-item" data-toggle="tooltip" data-placement="top" title="Settings">
                <a class="nav-link text-center m-2"
                    href=" @if(Auth::user()->roles->contains(3)) {{ url('dashboard/vendorsetting') }} @else {{ route('dashboard.settings.index') }} @endif">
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
    <ul class="side-menu mt-3">
        <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='home') }}"><i
                    class="side-menu__icon ti-home"></i><span class="side-menu__label">Dashboard</span></a>
    </li>

    @can('product_management')
    {{-- @php
    $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fe fe-shopping-bag"></i><span
                class="side-menu__label">Product</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            @can('product_access')
            <li><a href="{{ route('dashboard.product-menu') }}" class="slide-item">Add Product</a></li>
            @endcan
            @can('product_access')
            <li><a href="{{ route('dashboard.product.index') }}" class="slide-item">Approved Product</a></li>
            @endcan
            @can('product_access')
            <li><a href="{{ route('dashboard.pending-product') }}" class="slide-item">Pending Product</a></li>
            @endcan
            @if(Auth::user()->roles->first()->title == 'Admin')
                @can('product_access')
                <li><a href="{{ route('dashboard.multiple-product-file') }}" class="slide-item">Multiple Product File</a></li>
                @endcan
            @endif
            @can('category_access')
            <li><a href="{{ route('dashboard.category.index') }}" class="slide-item">Category</a></li>
            @endcan

            @can('attribute_access')
            <li><a href="{{ route('dashboard.attribute.index') }}" class="slide-item">Attribute</a></li>
            @endcan

        </ul>
    </li>
    @endcan


    @can('order_access')
    @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp

    <li class="slide">
        <a class="side-menu__item" data-toggle="slide"
           href="{{ route('dashboard.order.index') }}">
            <i class="side-menu__icon fe fe-shopping-cart"></i>
            <span class="side-menu__label">Order</span>
        </a>
    </li>
    @endcan



    @can('return_policy_access')
    {{-- @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    {{-- <li class="slide{{ $isDisabled ? ' disabled' : '' }}"> --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.return-policy.index') }}"><i
                class="side-menu__icon fe fe-book-open"></i><span class="side-menu__label">Return Policy</span></a>
    </li>
    @endcan

    {{-- @can('permission_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.permissions.index') }}"><i
                class="side-menu__icon fe fe-book-open"></i><span class="side-menu__label">Permissions</span></a>
    </li>
    @endcan --}}

    @can('shipping_policy_access')
    {{-- @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.shipping-policy.index') }}"><i
                class="side-menu__icon fe fe-book-open"></i><span class="side-menu__label">Shipping Policy</span></a>
    </li>
    @endcan
    @can('product_sponsor_access')
    {{-- @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.product-sponsor.index') }}"><i
                class="side-menu__icon fe fe-book-open"></i><span class="side-menu__label">Product Sponsor</span></a>
    </li>
    @endcan

    @can('user_address_access')
    {{-- @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.address.index') }}"><i
                class="side-menu__icon fa fa-map-marker"></i><span class="side-menu__label">Address</span></a>
    </li>
    @endcan

    @can('pickUp_policy_access')
    {{-- @php
        $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('dashboard.pickup-policy.index') }}"><i
                class="side-menu__icon fe fe-book-open"></i><span class="side-menu__label">PickUp Policy</span></a>
    </li>
    @endcan

    @can('order_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.transaction.index') }}"><i
                class="side-menu__icon fe fe-shopping-cart"></i><span class="side-menu__label">Plans
                Transaction</span></a>
    </li>
    @endcan



    @if(Auth::user()->id != 1)
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="https://diriseapp.com/en/dashboard/"><i
        {{-- <a class="side-menu__item" data-toggle="slide" href="https://dev-dirise.eoxyslive.com/en/dashboard/"><i --}}
                class="side-menu__icon fe fe-user"></i><span class="side-menu__label">Switch to Customer</span></a>
    </li>
    @endif
   
    @can('page_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fe fe-book-open"></i><span
                class="side-menu__label">Pages</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li><a href="{{route('dashboard.homepage.edit',1) }}" class="slide-item">Home</a></li>
            <li><a href="{{route('dashboard.pages.index') }}" class="slide-item">Page List</a></li>
            <li><a href="{{ route('dashboard.pages.create') }}" class="slide-item">Add New </a></li>
        </ul>
    </li>
    @endcan

    @if(Auth::user()->roles->first()->title == 'Admin')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.legal-document.index') }}"><i
                class="side-menu__icon fe fe-message-square"></i><span class="side-menu__label">Legal Documents</span></a>
    </li>

    @endif
    @can('blogs_access')
   
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.blogs.index') }}"><i
                class="side-menu__icon fe fe-message-square"></i><span class="side-menu__label">Blogs</span></a>
    </li>
    @endcan

    @can('faq_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fa fa-commenting"></i><span
                class="side-menu__label">FAQ</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li><a href="{{route('dashboard.faq.index') }}" class="slide-item">FAQ List</a></li>
            <li><a href="{{ route('dashboard.faq.create') }}" class="slide-item">Add New</a></li>
        </ul>
    </li>
    @endcan
    @can('promotion')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.vender-promotion.index') }}"><i
                class="side-menu__icon fa fa-trophy"></i><span class="side-menu__label">Promotion</span></a>
    </li>
    @endcan
    @can('testimonal_access')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.testimonials.index') }}"><i
                class="side-menu__icon fe fe-message-circle"></i><span class="side-menu__label">Testimonal</span></a>
    </li>
    @endcan
    @can('menu_access')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.menus.index') }}"><i
                class="side-menu__icon icon icon-list"></i><span class="side-menu__label">Menus</span></a>
    </li>
    @endcan
    @can('log_access')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.logActivity') }}"><i
                class="side-menu__icon icon icon-clock"></i><span class="side-menu__label"> Users Logs</span></a>
    </li>
    @endcan
    @can('report_access')
   
    @endcan
    @can('widgets_access')
    
    @endcan
    {{-- @php
    $isDisabled = Auth::user()->active_plan_id == null && Auth::user()->roles->first()->title != 'Admin';
    @endphp --}}
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon icon icon-wallet"></i><span
                class="side-menu__label">Wallet</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            @can('coupon_access')
            <li><a href="{{ route('dashboard.coupon.index') }}" class="slide-item">Coupons</a></li>
            <li><a href="{{ route('dashboard.store-cadit') }}" class="slide-item">Store Credit</a></li>
            @endcan
        </ul>
    </li>
    @can('reviews_access')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.review.index') }}"><i
                class="side-menu__icon icon icon-star"></i><span class="side-menu__label">Reviews</span></a>
    </li>
    @endcan

   
    @can('vuser_access')
   
    @endcan
    @can('store_settings')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon icon icon-people"></i><span
                class="side-menu__label">Vendors</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
           
    @can('general_setting')
    <li class="sub-slide">
        <a class="sub-side-menu__item" data-toggle="sub-slide" href="#"><span
                class="sub-side-menu__label">Setting</span><i class="sub-angle fa fa-angle-right"></i></a>
        <ul class="sub-slide-menu">
            <li><a class="sub-slide-item" href="{{route('dashboard.general-setting.index') }}">General setting</a></li>
        </ul>
    </li>
    @endcan
    {{-- <li><a href="{{$isDisabled ? 'javascript:void(0)' : route('dashboard.withdrow.index') }}" class="slide-item">Withdrawal Request</a></li> --}}
    <li><a href="{{route('dashboard.vendor-earning-list') }}" class="slide-item">Vendor Earnings</a></li>
    </ul>
    </li>
    @endcan
    @can('withdrawl_settings')
    {{-- <li>
        <a class="side-menu__item{{ $isDisabled ? ' disabled' : '' }}" href="{{$isDisabled ? 'javascript:void(0)' : route('dashboard.withdrow.index') }}"><i
                class="side-menu__icon icon icon-wallet"></i><span class="side-menu__label">withdrawal
                requests</span></a>
    </li> --}}
    <li>
        <a class="side-menu__item" href="{{route('dashboard.vendor-earning-list') }}"><i
                class="side-menu__icon fa fa-usd"></i><span class="side-menu__label">Vendor Earnings</span></a>
    </li>
    @endcan
    @can('vendor_settings')
    <li>
        <a class="side-menu__item" href="{{ route('dashboard.vendor-setting') }}"><i
                class="side-menu__icon icon icon-settings"></i><span class="side-menu__label"> Vendor Settings</span></a>
    </li>
    @endcan

    @if(Auth::user()->roles->first()->title != 'Admin')
        <li>
            <a class="side-menu__item" href="{{ route('dashboard.social-media') }}"><i
                    class="side-menu__icon fa fa-facebook"></i><span class="side-menu__label"> Social Media</span></a>
        </li>
    @endif

    @if(Auth::user()->roles->first()->title != 'Admin')
        <li>
            <a class="side-menu__item" href="{{ route('dashboard.store-time') }}"><i
                    class="side-menu__icon fa fa-clock-o"></i><span class="side-menu__label"> Store Timing</span></a>
        </li>
    @endif

    @if(Auth::user()->roles->first()->title != 'Admin')
        <li>
            <a class="side-menu__item" href="{{ route('dashboard.store-logo') }}"><i
                    class="side-menu__icon fa fa-picture-o"></i><span class="side-menu__label"> Store Logo & Banner</span></a>
        </li>
    @endif

    <li>
        <a class="side-menu__item" href="{{ route('terms-condition') }}"><i
                class="side-menu__icon fa fa-tasks"></i><span class="side-menu__label"> Terms & Conditions</span></a>
    </li>
    @can('user_management_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"> <i class="side-menu__icon fe fe-user"></i><span
                class="side-menu__label">Users Management</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
           
    @can('user_access')
    <li><a href="{{route('dashboard.users.index') }}" class="slide-item">User</a></li>
    @endcan

    <!-- <li><a href="{{ route('dashboard.author.index') }}" class="slide-item">Authors</a></li> -->
    <li><a href="{{route('dashboard.vendor.index') }}" class="slide-item">Vendor</a></li>
    <li><a href="{{route('dashboard.vender-category.index') }}" class="slide-item">Vendor Category</a></li>
    <li><a href="{{route('dashboard.vender-type.index') }}" class="slide-item">Vendor Type</a></li>
    <li><a href="{{route('dashboard.vender-plan.index') }}" class="slide-item">Vendor Plans</a></li>
    </ul>
    </li>
    @endcan

   

    @if(Auth::user()->roles->first()->title == 'Admin')
    
   

    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i
            class="side-menu__icon fa fa-briefcase"></i><span class="side-menu__label">Jobs & Careers</span></a>
        <ul class="slide-menu">
            <li><a href="{{ route('dashboard.jobs-careers.index') }}" class="slide-item">Jobs List</a></li>
            <li><a href="{{ route('dashboard.user-career-form.index') }}" class="slide-item">Career Forms List</a></li>
           
        </ul>
    </li>



    <li class="slide">
            <a class="side-menu__item" data-toggle="slide" href="{{ route('dashboard.department-of-dirise.index') }}"><i
        class="side-menu__icon fa fa-user-circle-o"></i><span class="side-menu__label">Department of Dirise</span></a>
    </li>

    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('dashboard.want-to-sell.edit',1) }}">
            <i class="side-menu__icon fa fa-user-circle-o"></i>
            <span class="side-menu__label">Want To Sell</span>
        </a>
    </li>
    
    
    @endif
  
    @can('web_settings')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fe fe-settings"></i><span
                class="side-menu__label"> Web Settings</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li><a href="{{ route('dashboard.currency.index') }}" class="slide-item">Currency</a></li>
            <li><a href="{{ route('dashboard.mail.index') }}" class="slide-item">Mail Template</a></li>
            <li><a href="{{ route('dashboard.tax.index') }}" class="slide-item">Tax Settings</a></li>
            <li><a href="{{ route('dashboard.settings.index') }}" class="slide-item">Settings</a></li>
            <li><a href="{{ route('dashboard.app-setting.index') }}" class="slide-item">App Settings</a></li>
            <li><a href="{{ route('dashboard.notifications.index') }}" class="slide-item">Notifications</a></li>
            <li><a href="{{ route('dashboard.country-list') }}" class="slide-item">Countries</a></li>
           
        </ul>
    </li>
    @endcan

    @if(Auth::user()->roles->first()->title == 'Admin')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{route('dashboard.offer.index') }}"><i
                class="side-menu__icon fe fe-message-square"></i><span class="side-menu__label">Offer</span></a>
    </li>

    @endif

    @can('support_access')
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#"><i class="side-menu__icon fe fe-slack"></i><span
                class="side-menu__label">Support</span><i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li><a href="{{route('dashboard.support-tickets.index') }}" class="slide-item">All tickets</a></li>
            <li><a href="{{route('dashboard.support-category.index') }}" class="slide-item">Support Category</a></li>
        </ul>
    </li>
    @endcan
    @can('clear_cache')
    <li>
        <a class="side-menu__item" href="{{route("dashboard.cookie-cache-clear")}}">
            <i class="side-menu__icon ti-brush-alt"></i><span class="side-menu__label">Clear Cache</span>
        </a>
    </li>
    @endcan
    </ul>
</aside>
<!--/APP-SIDEBAR-->