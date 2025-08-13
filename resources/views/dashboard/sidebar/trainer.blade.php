<div class="app-sidebar sidebar-shadow">
    <div class="app-header__logo">
        <div class="logo-src"></div>
    </div>

    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu">
                <li class="app-sidebar__heading">Trainer Dashboard</li>
                <li>
                    <a href="/trainer" class="mm-active">
                        <i class="metismenu-icon pe-7s-rocket"></i>
                        Dashboard
                    </a>
                </li>
                <li class="app-sidebar__heading">Groups</li>
                <li  >
                    <a href="{{route('coursesOfTrainer')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        My Groups
                    </a>
                </li>




                <li class="app-sidebar__heading">Students Results</li>
                <li>
                <a href="{{route('studentResults.create')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        Students Results
                    </a>
                </li>



                <li>
                     <a href="{{route('studentResults.index')}}">
                        <i class="metismenu-icon pe-7s-display2"></i>
                        List of Students
                    </a>
                </li>
           
            
            </ul>
        </div>
    </div>
</div>   
             