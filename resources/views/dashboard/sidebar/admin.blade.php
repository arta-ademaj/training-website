<div class="app-sidebar sidebar-shadow">
    <div class="app-header__logo">
        <div class="logo-src"></div>
    </div>

    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu">
                <li class="app-sidebar__heading">Admin Dashboard</li>
                <li>
                    <a href="/admin" class="mm-active">
                        <i class="metismenu-icon pe-7s-rocket"></i>
                        Dashboard
                    </a>
                </li>
                <li class="app-sidebar__heading">USERS</li>
                <li  >
                    <a href="{{route('users.create')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        Add User
                    </a>
                </li>
                <li>
                    <a href="{{route('users.index')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        List
                    </a>
                </li>
                <li class="app-sidebar__heading">Courses</li>
                <li>
                <a href="{{route('courses.create')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        Add Course
                    </a>
                </li>
                <li>
                     <a href="{{route('courses.index')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        Courses List
                    </a>
                </li>
                <li class="app-sidebar__heading">Manage Courses</li>
                <li>
                    <a href="{{route('coursesDetails.create')}}">
                        <i class="metismenu-icon pe-7s-mouse">
                        </i>Manage Course
                    </a>
                </li>
                <li>
                    <a href="{{route('coursesDetails.index')}}">
                        <i class="metismenu-icon pe-7s-eyedropper">
                        </i>List
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>   
             