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
                ['route' => 'clients', 'is' => 'client*', 'icon' => 'users', 'label' => 'Clients'],
                ['route' => 'invoices', 'is' => 'invoice*', 'icon' => 'file-text', 'label' => 'Invoices'],
                ['route' => 'travel-agency','is' => 'travel-agency*','icon' => 'building-2','label' => 'Travel Agencies'],
                ['route' => 'users', 'is' => 'user*', 'icon' => 'user', 'label' => 'Users'],
                ['route' => 'permissions.index','is' => 'permissions*','icon' => 'lock','label' => 'Permissions'],
                ['route' => 'roles.index', 'is' => 'roles*', 'icon' => 'shield','label' => 'Roles'],
                ['route' => 'company', 'is' => 'company*', 'icon' => 'briefcase','label' => 'Company'],
                ['route' => 'partner', 'is' => 'partner*', 'icon' => 'handshake','label' => 'Partner'],
                ['route' => 'payment.history','is' => 'payment-history*','icon' => 'credit-card','label' => 'Payment History'],
                ['route' => 'receivedAmounts','is' => 'receivedAmounts*','icon' => 'dollar-sign','label' => 'Received Amount'],
                ['route' => 'required-documents.index','is' => 'required-documents*','icon' => 'file-check','label' => 'Required Documents'],
                ['route' => 'compare', 'is' => 'compare*', 'icon' => 'compare','label' => 'Compare'],
                ['route' => 'travelers.index','is' => 'travelers*','icon' => 'users-round','label' => 'Travelers'],
                ['route' => 'default-documents','is' => 'default-documents*','icon' => 'file','label' => 'Default Documents'],
                ['route' => 'service-types.index','is' => 'service-types*','icon' => 'list','label' => 'Service Types'],
                ['route' => 'profile.edit','is' => 'profile*','icon' => 'user-circle','label' => 'Profile'],
            ];
        @endphp

        @foreach ($menuItems as $item)
            @php
                /** @var User $user */
                $user = auth()->user();
                $hasAccess = $user->can($item['route']);
                $isActive = Request::is($item['is']) ? 'bg-success text-white' : '';
                $url = route($item['route']);
            @endphp
            @if ($hasAccess)
                <li>
                    <a href="{{ $url }}" class="menu-link text-decoration-none text-black {{ $isActive }}">
                        <div class="s-logo px-3 d-flex align-items-center">
                            <i data-lucide="{{ $item['icon'] }}"></i>
                            <span class="s-title ms-2">{{ $item['label'] }}</span>
                        </div>
                    </a>
                </li>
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
