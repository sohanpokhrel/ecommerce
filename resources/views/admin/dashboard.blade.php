<x-admin-app-layout>
    <div>
        <h1>{{ Auth::guard('admin')->user()->role }}</h1>
        <div>
            @php
                $stores = Auth::guard('admin')->user()->stores;
                $status = $stores->isNotEmpty() ? $stores->first()->status : 'closed';
            @endphp

            @if ($status == 'pending')
                <h3>Your shop is under review.</h3>
            @elseif ($status == 'active')
                <h3>Your shop is active.</h3>
            @elseif ($status == 'inactive')
                <h3>Your shop is inactive.</h3>
            @else
                <h3>You do not have a shop.</h3>
            @endif
        </div>
    </div>
</x-admin-app-layout>
