<x-frontend-layout>
    <div>
        <div class="container">
            <div>
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                    @method('POST')

                    <!-- Select All Button -->
                    <button type="button" id="selectAll">Select All</button>
                    <button type="button" id="deselectAll">Deselect All</button>

                    @foreach ($carts as $cart)
                        <div>
                            <input type="checkbox" name="carts[]" id="cart{{ $cart->product->id }}"
                                value="{{ $cart->product->id }}">
                            <label for="cart{{ $cart->product->id }}">
                                {{ $cart->product->name }}
                            </label>
                        </div>
                    @endforeach

                    <button type="submit">Submit</button>
                </form>

                <!-- Display Count of Selected Items -->
                <p>Selected items: <span id="selectedCount">0</span></p>
            </div>
            <div>
                <h1>Order Summary</h1>
                <h3>Total Items: <span id="orderTotalCount">0</span></h3>
            </div>
        </div>
    </div>

    <!-- Include Compiled JavaScript File -->
    <script src="{{ asset('js/order.js') }}"></script>
</x-frontend-layout>
