<div class="side-menu">
    <ul class="p-0 m-0">
        <li>
            <a href="{{ route('dashboard') }}"
               class="menu-link text-decoration-none text-black
            {{ Request::is('/') ? 'bg-success text-white' : '' }}">
                <div class="test">
                    <div class="s-logo px-3">
                        <img src="/theme/1.svg" alt="">
                        <div class="s-title">
                            <div>Home</div>
                        </div>
                    </div>
                </div>
                <div class="icon d-none">
                    <i class="fa fa-angle-right" style="font-size: 17px; color: #8890b5;" aria-hidden="true"></i>
                </div>
            </a>
        </li>
        @php
            $menuItems = [
                ['route' => 'clients', 'is' => 'client*', 'img' => '/theme/5.svg', 'label' => 'Clients'],
                ['route' => 'invoices', 'is' => 'invoice*', 'img' => '/theme/6.svg', 'label' => 'Invoices'],
                ['route' => 'travel-agency','is' => 'travel-agency*','img' => '/theme/10.svg','label' => 'Travel Agencies',],
                ['route' => 'users', 'is' => 'user*', 'img' => '/theme/7.svg', 'label' => 'Users'],
                ['route' => 'permissions.index','is' => 'permissions*','img' => '/theme/3.svg','label' => 'Permissions',],
                ['route' => 'roles.index', 'is' => 'roles*', 'img' => '/theme/4.svg', 'label' => 'Roles'],
                ['route' => 'company', 'is' => 'company*', 'img' => '/theme/8.svg', 'label' => 'Company'],
                ['route' => 'partner', 'is' => 'partner*', 'img' => '/theme/9.svg', 'label' => 'Partner'],
                ['route' => 'payment.history','is' => 'payment-history*','img' => '/theme/14.svg','label' => 'Payment History',],
                ['route' => 'receivedAmounts','is' => 'receivedAmounts*','img' => '/theme/22.svg','label' => 'Received Amount',],
                ['route' => 'required-documents.index','is' => 'required-documents*','img' => '/theme/22.svg','label' => 'Required Documents',],
                ['route' => 'compare', 'is' => 'compare*', 'img' => '/theme/15.svg', 'label' => 'Compare'],
                ['route' => 'travelers.index','is' => 'travelers*','img' => '/theme/13.svg','label' => 'Travelers',],
                ['route' => 'default-documents','is' => 'default-documents*','img' => '/theme/16.svg','label' => 'Default Documents'],
                ['route' => 'service-types.index','is' => 'service-types*','img' => '/theme/13.svg','label' => 'Service Types',],
                ['route' => 'profile.edit','is' => 'profile*','img' => '/theme/7.svg','label' => 'Profile',],
                ['route' => 'traveler.profile','is' => 'traveler-profile','img' => '/theme/15.svg','label' => 'My Travelers',],
            ];
        @endphp

        @foreach ($menuItems as $item)
            @php
                                $hasAccess = auth()->user()->can($item['route']);
                                // dd($hasAccess);
                                $isActive = Request::is($item['is']) ? 'bg-success text-white' : '';
                                $customClass = $item['class'] ?? '';
                                $url = route($item['route']);
            @endphp
            @if ($hasAccess)
                <li>
                    <a href="{{ $url }}"
                       class="menu-link text-decoration-none text-black {{ $customClass }} {{ $isActive }}">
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
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-link text-decoration-none text-black border-0 bg-transparent">
                    <div class="s-logo px-3">
                        <img src="/theme/12.svg" alt="">
                        <div class="s-title">
                            <div>Logout</div>
                        </div>
                    </div>
                </button>
            </form>
        </li>
    </ul>
</div>
