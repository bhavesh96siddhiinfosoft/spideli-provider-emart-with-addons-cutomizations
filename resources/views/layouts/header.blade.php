<div class="navbar-header">
    <a class="navbar-brand" href="<?php echo URL::to('/'); ?>">
        <!-- Logo icon -->
        <b>
            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
            <!-- Dark Logo icon -->
            <img src="{{ asset('/images/logo_web.png') }}" onerror="this.onerror=null; this.src='{{ asset('/images/logo_web.png') }}';" alt="homepage" class="dark-logo mt-3 mr-5" width="100%" id="logo_web">
            <!-- Light Logo icon -->
            <img src="{{ asset('images/logo-light-icon.png') }}" onerror="this.onerror=null; this.src='{{ asset('images/logo-light-icon.png') }}';" alt="homepage" class="light-logo">
        </b>
        <!--End Logo icon -->
        <!-- Logo text -->
        <span>
            <!-- dark Logo text -->
            <!-- <img src="assets/images/logo-text.png" alt="homepage" class="dark-logo" /> -->
            <!-- Light Logo text -->    
            <!-- <img src="assets/images/logo-light-text.png" class="light-logo" alt="homepage" /> -->
        </span>
    </a>
</div>
<div class="navbar-collapse">
    <!-- ============================================================== -->
    <!-- toggle and nav items -->
    <!-- ============================================================== -->
    <ul class="navbar-nav mr-auto mt-md-0">
        <!-- This is  -->
        <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="mdi mdi-menu"></i></a> </li>
        <li class="nav-item m-l-10"> <a class="nav-link sidebartoggler hidden-sm-down text-muted waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
        <!-- ============================================================== -->
        <!-- Comment -->
    </ul>
    <!-- ============================================================== -->
    <!-- User profile and search -->
    <!-- ============================================================== -->
    {{-- The provider's region, as in the store panel: hidden until layouts/app.blade.php fills it, so a provider without a
         region gets no empty control. No "d-flex" here: its !important would show the empty box. --}}
    <div style="display: none;" class="region-list icon align-items-center text-light ml-2" id="region_dropdown_box" title="{{ trans('lang.region_header_help') }}">
        <div class="region-select">
            <i class="mdi mdi-earth"></i>
        </div>
        <div class="region-options">
            <select class="form-control text-dark" id="region_dropdown" aria-label="{{ trans('lang.region') }}"></select>
        </div>
    </div>

    <div style="visibility: hidden;" class="language-list icon d-flex align-items-center text-light ml-2" id="language_dropdown_box">
        <div class="language-select">
            <i class="fa fa-globe"></i>
        </div>
        <div class="language-options">
            <select class="form-control changeLang text-dark" id="language_dropdown"></select>
        </div>
    </div>
    <ul class="navbar-nav my-lg-0">
       

        <!-- Profil -->
        <li class="nav-item dropdown">

		 <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="{{ asset('/images/users/user-new.png') }}"  onerror="this.onerror=null; this.src='{{ asset('/images/users/user-new.png') }}';" alt="user" class="profile-pic userimage"></a>
        
            <div class="dropdown-menu dropdown-menu-right scale-up">
                <ul class="dropdown-user">
                    <li>
                        <div class="dw-user-box">
                            <div class="u-img"><img src="{{ asset('/images/users/user-2.png') }}" onerror="this.onerror=null; this.src='{{ asset('/images/users/user-2.png') }}';" class="userimage" alt="user" style="max-width: 45px;"></div>
                            <div class="u-text">
                                <h4 id="username"></h4>
                                <h4 id="email" class="mt-1"></h4>
                            </div>
                        </div>
                    </li>
                    <li role="separator" class="divider"></li>
                    <li><a href="{{ route('user.profile') }}"><i class="ti-user"></i>  {!! trans('lang.user_profile') !!}</a></li>
                    <li><a href="javascript:void(0)" id="spPushMenu"><i class="fa fa-bell"></i>  {{ trans('lang.wp_menu') }}</a></li>   {{-- F83 --}}
                    <li role="separator" class="divider"></li>
                    <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> {{ __('Logout') }}</a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                    </form>
                </ul>
            </div>
        </li>
    </ul>
</div>

<script>
    var doNotDeleteAlert = "This is for demo, We can not allow to delete";
</script>