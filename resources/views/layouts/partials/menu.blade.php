@auth
    @if (Auth::user()->hasRole(['Developer','Admin']))
        <section id="top-menu-section" class="bg-dark">
            <div>
                <a href="{{ route('console.index') }}" class="dashboard">Dashboard</a>
            </div>
        </section>
    @endif
@endauth
<section id="header-section">
    <div class="paper-maker-topnav" id="paper-maker-top-nav">
        <a href="{{ route('home.index') }}" class="pk-site-logo">
            <img class="my-2" src="{{asset("images/Paper-maker-logo.png")}}" alt="Paper Maker Logo">
        </a>
        <a href="{{ route('generate.index') }}"
           class="generate-test {{ (request()->is('generate-paper')) ? 'active' : '' }}">Generate <span>Test</span> </a>
        <a href="{{ route('offers') }}" class="profile {{ (request()->is('offers')) ? 'active' : '' }}">Offers</a>
        <a href="{{ route('generate.saved') }}" class="saved-paper {{ (request()->is('save-paper')) ? 'active' : '' }}">Saved
            <span>Papers</span></a>
        @auth
            <a href="{{ route('profile.index')}}"
               class=" {{ (request()->is('profile')) ? 'active' : '' }}"
               title="{{auth()->user()->name}}&nbsp;">Profile</a>
        @endauth
        @guest
            <a href="{{ route('login.perform') }}" class="{{ (request()->is('login')) ? 'active' : '' }}">Login</a>
            <a href="{{ route('register.perform') }}"
               class="{{ (request()->is('register')) ? 'active' : '' }}">Sign-up</a>
        @endguest
    </div>
</section>
