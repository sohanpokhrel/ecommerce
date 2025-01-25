<x-frontend-layout>

    <form action="{{ route('order.store') }}" method="post">
        @csrf
        @method('post')
        <div class="bg-gray-100 font-sans">

            <!-- Header -->
            <header class="bg-green-500 text-white py-4 shadow-md">
                <div class="container mx-auto text-center">
                    <h1 class="text-3xl font-bold">Product Store</h1>
                </div>
            </header>

            <!-- Main Content -->
            @if (count($products) > 0)
                <main class="py-10">
                    <div class="container mx-auto px-4">
                        <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6">



                            {{-- address --}}
                            @if (count($addresses) > 0)
                                <div class="bg-gray-100 p-6">
                                    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg">
                                        <h2 class="text-2xl font-semibold mb-4">Select Your Address</h2>

                                        @foreach ($addresses as $address)
                                            <div class="flex items-center border-b border-gray-200 py-4">
                                                <input type="radio" id="address{{ $address->id }}"
                                                    name="shipping_address_id" value="{{ $address->id }}"
                                                    class="mr-4 text-green-500 focus:ring-green-500">
                                                <label for="address{{ $address->id }}" class="flex-1">
                                                    <div class="text-lg font-semibold text-gray-800">
                                                        {{ $address->title }}
                                                    </div>
                                                    <div class="text-gray-600">
                                                        <p>{{ $address->province }}, {{ $address->city }}</p>
                                                        <p>Ward: {{ $address->ward }}</p>
                                                        <p class="text-gray-500 text-sm">{{ $address->address_note }}
                                                        </p>
                                                    </div>
                                                </label>
                                                @error('Shipping_address_id')
                                                    <div>{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="py-4">
                                    <a href="{{ route('address.create') }}"
                                        class="text-main text-md border border-[#2bbb2b] px-4 py-2 rounded-md bg-[#2bbb2b]">Create
                                        Address</a>
                                </div>
                            @endif
                            {{-- address --}}







                            <h2 class="text-2xl font-bold text-gray-800 mb-4">Product Details</h2>

                            <!-- Table -->
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">

                                    @php
                                        $grand_total = 0;
                                    @endphp
                                    @foreach ($carts as $cart)
                                        @php
                                            $sp = $cart->product->selling_price;
                                            $dis_per = $cart->product->discount_percent;
                                            $total_price = $sp * $cart->qty;
                                            $dis_amt = ($total_price * $dis_per) / 100;
                                            $total_amt = $total_price - $dis_amt;
                                            $grand_total += $total_amt;
                                        @endphp
                                        <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                                            <tr>
                                                <th class="py-3 px-4 border-b">Attribute</th>
                                                <th class="py-3 px-4 border-b">Value</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-gray-800 text-sm">
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Product Name</td>
                                                <td class="py-3 px-4 border-b">{{ $cart->product->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Product Quantity</td>
                                                <td class="py-3 px-4 border-b">{{ $cart->qty }}</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Original Price</td>
                                                <td class="py-3 px-4 border-b">Rs {{ $cart->product->selling_price }}/-
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Total Price</td>
                                                <td class="py-3 px-4 border-b">Rs {{ $total_price }}/-</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Discount Percentage</td>
                                                @if (!empty($cart->product->discount_percent))
                                                    <td class="py-3 px-4 border-b">
                                                        {{ $cart->product->discount_percent }}%
                                                    </td>
                                                @else
                                                    <td class="py-3 px-4 border-b">0%</td>
                                                @endif
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Discount Amount</td>
                                                <td class="py-3 px-4 border-b">Rs {{ $dis_amt }}/-</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-4 border-b font-medium">Final Selling Price</td>
                                                <td class="py-3 px-4 border-b font-bold text-[#333333]">Rs
                                                    {{ $total_amt }}/-
                                                </td>
                                            </tr>
                                        </tbody>
                                        <input type="text" name="orders[]" value="{{ $cart->id }}" hidden
                                            id="order{{ $cart->id }}">
                                    @endforeach
                                </table>
                                <h1 class="text-2xl font-bold text-gray-800 pt-3">Grand Total: Rs
                                    {{ number_format($grand_total, 2) }}
                                </h1>
                            </div>

                            <div class="mt-6">
                                <button
                                    class="w-full py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition duration-300 ease-in-out">
                                    Place Order
                                </button>
                            </div>
                        </div>
                    </div>
                </main>
            @else
                <h1 class="text-2xl font-bold text-gray-800">Your Cart is Empty</h1>
            @endif
        </div>
    </form>
</x-frontend-layout>
