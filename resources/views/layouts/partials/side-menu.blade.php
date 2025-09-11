@php use App\Models\User; @endphp
<div class="side-menu">
    <ul class="p-0 m-0">
        <li>
            <a href="{{ route('dashboard') }}"
               class="menu-link text-decoration-none text-black
       {{ Request::is('/') ? 'bg-success text-white' : '' }}">
                <div class="test">
                    <div class="s-logo px-3">
                        <i data-lucide="home"></i>
                        <span class="s-title ms-2">Home</span>
                    </div>
                </div>
                <div class="icon d-none">
                    <i class="fa fa-angle-right" style="font-size: 17px; color: #8890b5;" aria-hidden="true"></i>
                </div>
            </a>
        </li>

        @php
            $menuItems = [
                ['route' => 'clients', 'icon' => 'users', 'label' => 'Clients'],
                ['route' => 'invoices', 'icon' => 'file-text', 'label' => 'Invoices'],
                ['route' => 'travel-agency','icon' => 'building-2','label' => 'Travel Agencies'],
                ['route' => 'users' , 'icon' => 'user', 'label' => 'Users'],
                ['route' => 'permissions.index','icon' => 'lock','label' => 'Permissions'],
                ['route' => 'roles.index', 'icon' => 'shield','label' => 'Roles'],
                ['route' => 'company', 'icon' => 'briefcase','label' => 'Company'],
                ['route' => 'partner', 'icon' => 'handshake','label' => 'Partner'],
                ['route' => 'payment.history','icon' => 'credit-card','label' => 'Payment History'],
                ['route' => 'receivedAmounts','icon' => 'dollar-sign','label' => 'Received Amount'],
                ['route' => 'required-documents.index','icon' => 'file-check','label' => 'Required Documents'],
                ['route' => 'compare', 'icon' => 'scale','label' => 'Compare'],
                ['route' => 'travelers.index','icon' => 'users-round','label' => 'Travelers'],
                ['route' => 'default-documents','icon' => 'file','label' => 'Default Documents'],
                ['route' => 'service-types.index','icon' => 'list','label' => 'Service Types'],
                ['route' => 'profile.edit','icon' => 'user-circle','label' => 'Profile'],
                ['route' => 'profile.edit','icon' => 'settings', 'label' => 'Settings',
                    'children' =>[
                        ['route' => 'profile.edit','icon' => 'user-circle','label' => 'Profile'],
                        ['route' => 'default-documents','icon' => 'file','label' => 'Default Documents'],
                    ],
                ],
            ];
        @endphp

        @foreach ($menuItems as $item)
            @php
                /** @var User $user */
                $user = auth()->user();
                $isActive = isset($item['route']) && request()->routeIs($item['route'].'*') ? 'bg-success text-white' : '';
                $url = route($item['route']);
            @endphp
            @if(isset($item['children']))
                    <li>
                        <button onclick="toggleMenu('{{ Str::slug($item['label']) }}')"
                                class="menu-link text-decoration-none text-black w-100 d-flex justify-content-between align-items-center px-3 py-2 {{ $isActive }}">
                            <div class="d-flex align-items-center">
                                <i data-lucide="{{ $item['icon'] }}"></i>
                                <span class="s-title ms-2">{{ $item['label'] }}</span>
                            </div>
                            <i id="arrow-{{ Str::slug($item['label']) }}" data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>

                        <ul id="submenu-{{ Str::slug($item['label']) }}" class="d-none ms-4 list-unstyled">
                            @foreach ($item['children'] as $child)
                                @php
                                    $childActive = request()->routeIs(($child['route'] ?? '').'*') ? 'bg-light text-success' : '';
                                @endphp
                                @can ($child['route'])
                                    <li>
                                        <a href="{{ route($child['route']) }}" class="menu-link text-decoration-none text-black {{ $childActive }}">
                                            <div class="s-logo px-3 d-flex align-items-center">
                                                <i data-lucide="{{ $child['icon'] }}"></i>
                                                <span class="s-title ms-2">{{ $child['label'] }}</span>
                                            </div>
                                        </a>
                                    </li>
                                @endcan
                            @endforeach
                        </ul>
                </li>
                @else
                    @can ($item['route'])
                        <li>
                            <a href="{{ $url }}" class="menu-link text-decoration-none text-black {{ $isActive }}">
                                <div class="s-logo px-3 d-flex align-items-center">
                                    <i data-lucide="{{ $item['icon'] }}"></i>
                                    <span class="s-title ms-2">{{ $item['label'] }}</span>
                                </div>
                            </a>
                        </li>
                    @endcan
            @endif
            @endforeach

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-link text-decoration-none text-black border-0 bg-transparent">
                    <div class="s-logo px-3 d-flex align-items-center">
                        <i data-lucide="log-out"></i>
                        <span class="s-title ms-2">Logout</span>
                    </div>
                </button>
            </form>
        </li>
    </ul>
</div>
<script>
    function toggleMenu(label) {
        const submenu = document.getElementById(`submenu-${label}`);
        const arrow = document.getElementById(`arrow-${label}`);
        submenu.classList.toggle("d-none");
        arrow.classList.toggle("rotated");
    }
</script>
