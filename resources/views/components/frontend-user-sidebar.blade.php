<div>
    <ul class="pt-5 text-xl space-y-2">
        <li>
            <a href="">Profile Settings</a>
        </li>
        <li>
            <a href="">Purchase History</a>
        </li>
        <li>
            <a href="{{route('address.index')}}">Saved Address</a>
        </li>
        <li>
            <a href="">Change Password</a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault();
                                    this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </li>
    </ul>
</div>
