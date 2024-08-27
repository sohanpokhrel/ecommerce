<x-frontend-layout>
    @if (!empty($carts))
        <div class="container mx-auto px-4 py-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                SN
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Image
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Product
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Notes
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Qty
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Rate (Rs.)
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Discount (Rs.)
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Amt (Rs.)
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        @php
                            $totalAmount = 0;
                        @endphp
                        @foreach ($carts as $index => $cart)
                            @php
                                $product = $cart->product;
                                $rate = $product->selling_price;
                                $discount = $product->discount_percent;
                                $discountAmount = ($rate * $discount) / 100;
                                $price = $rate - $discountAmount;
                                $quantity = $cart->qty;
                                $amount = $price * $quantity;
                                $totalAmount += $amount;
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img class="w-16 h-16 object-cover rounded-md" src="{{ asset($product->image) }}"
                                        alt="{{ $product->name }}">
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $product->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ Str::limit($product->description, 20, '...') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ number_format($rate, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ number_format($discountAmount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ number_format($amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button data-modal-target="cart{{ $cart->id }}"
                                        data-modal-toggle="cart{{ $cart->id }}"
                                        class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        Edit
                                    </button>
                                    <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                            <i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>

                                <!-- Main modal -->
                                <div id="cart{{ $cart->id }}" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative p-4 w-full max-w-md max-h-full">
                                        <!-- Modal content -->
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 p-4">
                                            <!-- Modal header -->
                                            <div
                                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                                <h3 class="text-lg font-semibold primary">
                                                    Edit cart
                                                </h3>
                                                <button type="button"
                                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                                    data-modal-toggle="cart{{ $cart->id }}">
                                                    <svg class="w-3 h-3" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 14 14">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                                    </svg>
                                                    <span class="sr-only">Close modal</span>
                                                </button>
                                            </div>
                                            <!-- Modal body -->


                                            <div>
                                                <form class="p-2" action="{{ route('cart.update', $cart->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="space-y-4">
                                                        <input type="text" name="price" id="price"
                                                            value="{{ $rate }}" hidden>

                                                        <input type="text" name="product_id" id="product_id"
                                                            value="{{ $cart->id }}" hidden>

                                                        <input type="number" name="qty" id="qty"
                                                            min="1" value="{{ $cart->qty }}" max="99">
                                                        <button type="submit"
                                                            class="text-center
                                                        font-semibold m-auto px-6 py-2 rounded border border-[#2bbb2b] mt-5
                                                        bg-primary text-white hover:bg-[#2bbb2b] hover:text-black">
                                                            Submit
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Summary Section -->
                <div class="mt-6 flex justify-between items-center">
                    <div class="text-lg font-semibold text-gray-900 dark:text-white">
                        Total: Rs. {{ number_format($totalAmount, 2) }}
                    </div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-white">
                        Grand Total: Rs. {{ number_format($totalAmount, 2) }}
                    </div>
                </div>
                <div class="mt-6">
                    <div data-modal-target="cart{{ $product->id }}" data-modal-toggle="cart{{ $product->id }}"
                        class="grid col-span-2 bg-gray-200 py-4 px-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
                        Proceed to check out
                    </div>

                    <!-- Main modal -->
                    <div id="cart{{ $product->id }}" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-md max-h-full">
                            <!-- Modal content -->
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <!-- Modal header -->
                                <div
                                    class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                    <h3 class="text-lg font-semibold primary">
                                        Select Items
                                    </h3>
                                    <button type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-toggle="cart{{ $product->id }}">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2"
                                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->


                               <form action="{{route('order.index')}}" method="get">
                                    <div>
                                        <div class="container">
                                            <div>

                                                    <!-- Select All Button -->
                                                    <button type="button" id="selectAll">Select All</button>
                                                    <button type="button" id="deselectAll">Deselect All</button>

                                                    @foreach ($carts as $cart)
                                                        <div>
                                                            <input type="checkbox" name="carts[]"
                                                                id="cart{{ $cart->product->id }}"
                                                                value="{{ $cart->id }}">
                                                            <label for="cart{{ $cart->product->id }}">
                                                                {{ $cart->product->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                <!-- Display Count of Selected Items -->
                                                <p>Selected items: <span id="selectedCount">0</span></p>
                                            </div>

                                        </div>
                                    </div>
                                    <button>Submit</button>

                                    <!-- Include Compiled JavaScript File -->
                                    <script src="{{ asset('js/order.js') }}"></script>

                                </form>
                            </div>`
                        </div>
                    </div>
                </div>
            </div>
        @else
            <p class="text-center text-gray-500 dark:text-gray-400 py-8">No items in the cart.</p>
    @endif
</x-frontend-layout>
