<div class="side-menu ">
    <ul class="p-0 m-0">
        <li>
            <a href="{{route("home")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('home*') ? 'bg-success text-white' : '' }}">
                <div class="test ">
                    <div class="s-logo px-3 ">
                        <img src="/theme/1.svg" alt="">
                        <div class="s-title">
                            <div>Home</div>
                        </div>
                    </div>
                </div>
                <div class="icon d-none">
                    <i class="fa fa-angle-right" style="font-size: 17px; color: #8890b5;"
                       aria-hidden="true"></i>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="menu-link text-decoration-none text-black d-none
            {{ Request::is('#') ? 'bg-success text-white' : '' }}">
                <div class="test">
                    <div class="s-logo px-3">
                        <img src="/theme/2.svg" alt="">
                        <div class="s-title">
                            <div>Pages</div>
                        </div>
                    </div>
                </div>
                <div class="icon">
                    <i class="fa fa-angle-right" style="font-size: 20px; color: #8890b5;"
                       aria-hidden="true"></i>
                </div>
            </a>

            <div class="submenu">
                <div class="sub"><a href="#">Login</a></div>
                <div class="sub"><a href="#">Register</a></div>
                <div class="sub"><a href="#">Error404</a></div>
                <div class="sub"><a href="#">Error500</a></div>
                <div class="sub"><a href="#">Forgot Password</a></div>
                <div class="sub"><a href="#">Gallery</a></div>
            </div>
        </li>
        <li>
            <a href="{{route("clients")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('client*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/5.svg" alt="">
                    <div class="s-title">
                        <div>Clients</div>
                    </div>
                </div>
            </a>
        </li>
        @can("invoices")
        <li>
            <a href="{{route("invoices")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('invoice*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/6.svg" alt="">
                    <div class="s-title">
                        <div>Invoices</div>
                    </div>
                </div>
            </a>
        </li>
        @endcan
        <li>
            <a href="{{route("company")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('company*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/8.svg" alt="">
                    <div class="s-title">
                        <div>Company</div>
                    </div>
                </div>
            </a>
        </li>
        <li>
            <a href="{{route("partner")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('partner*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/9.svg" alt="">
                    <div class="s-title">
                        <div>Partner</div>
                    </div>
                </div>
            </a>
        </li>
        <li>
            <a href="/travel-agency" class="menu-link text-decoration-none text-black
            {{ Request::is('travel-agency*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/10.svg" alt="">
                    <div class="s-title">
                        <div>Travel Agencies</div>
                    </div>
                </div>
            </a>
        </li>
        <li>
            <a href="/xyz" class="menu-link text-decoration-none text-black d-none
            {{ Request::is('xyz*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/11.svg" alt="">
                    <div class="s-title">
                        <div>XYZ</div>
                    </div>
                </div>
            </a>
        </li>
        @can("users")
        <li>
            <a href="{{route("users")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('user*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/7.svg" alt="">
                    <div class="s-title">
                        <div>Users</div>
                    </div>
                </div>
            </a>
        </li>
        @endcan
        <li>
            <a href="{{route("logout")}}" class="menu-link text-decoration-none text-black
            {{ Request::is('logout*') ? 'bg-success text-white' : '' }} ">
                <div class="s-logo px-3">
                    <img src="/theme/12.svg" alt="">
                    <div class="s-title">
                        <div>Logout</div>
                    </div>
                </div>
            </a>
        </li>
        @can("permissions.index")
        <li>
            <a href="/permissions" class="menu-link text-decoration-none  text-black
            {{ Request::is('permissions*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/3.svg" alt="">
                    <div class="s-title">
                        <div>Permissions</div>
                    </div>
                </div>
            </a>
        </li>
        @endcan
        @can("roles.index")
        <li>
            <a href="/roles" class="menu-link text-decoration-none text-black
            {{ Request::is('roles*') ? 'bg-success text-white' : '' }}">
                <div class="s-logo px-3">
                    <img src="/theme/4.svg" alt="">
                    <div class="s-title">
                        <div>Roles</div>
                    </div>
                </div>
            </a>
        </li>
        @endcan
    </ul>
</div>
