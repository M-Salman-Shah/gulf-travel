@auth
    <a href="{{url('/')}}">Website</a>
    <a class="home {{ (request()->is('console')) ? 'active' : '' }}" href="{{route('console.index')}}">Home</a>
    @if (Auth::user()->hasRole(['Developer']))
        <a class="messages {{ (request()->is('console/messages')) ? 'active' : '' }}" href="{{route('console.messages')}}">Messages</a>
    @endif
    <a class="paid-customers {{ (request()->is('console/paid-customers')) ? 'active' : '' }}" href="{{route('paid.customers')}}">Paid Customers</a>
    <a class="free-customers {{ (request()->is('console/free-customers')) ? 'active' : '' }}" href="{{route('free.customers')}}">Free Customers</a>
    <a class="subject {{ (request()->is('console/subject')) ? 'active' : '' }}" href="{{route("console.subject")}}">Subject</a>
{{--    <a class="classTab {{ (request()->is('console/class')) ? 'active' : '' }}" href="{{route("console.class")}}">Class</a>--}}
    <a class="subjectClass {{ (request()->is('console/assign-subject')) ? 'active' : '' }}" href="{{route("console.assignSubject")}}">Assign Subject</a>
    <a class="chapter {{ (request()->is('console/chapter')) ? 'active' : '' }}" href="{{route('console.chapter')}}">Chapter</a>
    <a class="school {{ (request()->is('console/questions')) ? 'active' : '' }}" href="{{route('console.questions')}}">Questions</a>
    <a class="special {{ (request()->is('console/special')) ? 'active' : '' }}" href="{{route('console.special')}}">Special</a>
    <a class="assign-special {{ (request()->is('console/assign-special')) ? 'active' : '' }}" href="{{route('console.assignSpecial')}}">Assign Special</a>
    <a class="package {{ (request()->is('console/package')) ? 'active' : '' }}" href="{{route('package.index')}}">Packages</a>
    @if (Auth::user()->hasRole(['Developer']))
        <a class="{{ (request()->is('permissions')) ? 'active' : '' }}" href="{{ route('permissions.index') }}">Permissions</a>
        <a class="{{ (request()->is('roles')) ? 'active' : '' }}" href="{{ route('roles.index') }}">Roles</a>
        <a class="{{ (request()->is('users')) ? 'active' : '' }}" href="{{ route('users.index') }}">User</a>
    @endif
@endauth

