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
        @php
            $menuItems = [
                ['can' => null, 'route' => 'clients', 'is' => 'client*', 'img' => '/theme/5.svg', 'label' => 'Clients'],
                ['can' => 'invoices', 'route' => 'invoices', 'is' => 'invoice*', 'img' => '/theme/6.svg', 'label' => 'Invoices'],
                ['can' => null, 'route' => 'company', 'is' => 'company*', 'img' => '/theme/8.svg', 'label' => 'Company'],
                ['can' => null, 'route' => 'partner', 'is' => 'partner*', 'img' => '/theme/9.svg', 'label' => 'Partner'],
                ['can' => null, 'route' => null, 'href' => '/travel-agency', 'is' => 'travel-agency*', 'img' => '/theme/10.svg', 'label' => 'Travel Agencies'],
                ['can' => null, 'route' => null, 'href' => '/xyz', 'is' => 'xyz*', 'img' => '/theme/11.svg', 'label' => 'XYZ', 'class' => 'd-none'],
                ['can' => 'users', 'route' => 'users', 'is' => 'user*', 'img' => '/theme/7.svg', 'label' => 'Users'],
                ['can' => null, 'route' => 'logout', 'is' => 'logout*', 'img' => '/theme/12.svg', 'label' => 'Logout'],
                ['can' => 'permissions.index', 'route' => null, 'href' => '/permissions', 'is' => 'permissions*', 'img' => '/theme/3.svg', 'label' => 'Permissions'],
                ['can' => 'roles.index', 'route' => null, 'href' => '/roles', 'is' => 'roles*', 'img' => '/theme/4.svg', 'label' => 'Roles'],
                ['can' => 'receivedAmounts', 'route' => null, 'href' => '/receivedAmounts', 'is' => 'received*', 'img' => '/theme/22.svg', 'label' => 'Received Amount'],
                ['can' => null, 'route' => null, 'href' => '/compare', 'is' => 'compare*', 'img' => '/theme/15.svg', 'label' => 'compare'],
            ];
        @endphp

        @foreach($menuItems as $item)
            @if(is_null($item['can']) || (isset($item['can']) && Gate::allows($item['can'])))
                <li>
                    <a href="{{ isset($item['route']) ? route($item['route']) : $item['href'] }}" class="menu-link text-decoration-none text-black
                        {{ isset($item['class']) ? $item['class'] : '' }} {{ Request::is($item['is']) ? 'bg-success text-white' : '' }}">
                        <div class="s-logo px-3">
                            <img src="{{ $item['img'] }}" alt="">
                            <div class="s-title">
                                <div>{{ $item['label'] }}</div>
                            </div>
                        </div>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</div>
