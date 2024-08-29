<x-frontend-layout>
    @if (count($carts) > 0)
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
                                @if ($discount > 0)
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $discount }}%
                                    </td>
                                @else
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        0%
                                    </td>
                                @endif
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
                    <!-- Proceed to Checkout Button -->
                    <button data-modal-target="cart{{ $product->id }}" data-modal-toggle="cart{{ $product->id }}"
                        class="block w-full text-center font-semibold px-6 py-2 rounded border border-[#2bbb2b] bg-[#2bbb2b] text-white hover:bg-[#1d9a1d] hover:text-black transition-colors duration-300 ease-in-out">
                        Proceed to Check Out
                    </button>

                    <!-- Main Modal -->
                    <div id="cart{{ $product->id }}" tabindex="-1" aria-hidden="true"
                        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                        <div class="relative w-full max-w-md bg-white dark:bg-gray-700 rounded-lg shadow-lg p-6">
                            <!-- Modal Header -->
                            <div
                                class="flex items-center justify-between border-b border-gray-200 dark:border-gray-600 pb-3 mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Select Items</h3>
                                <button type="button"
                                    class="text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-600 dark:hover:text-white rounded-lg p-2"
                                    data-modal-toggle="cart{{ $product->id }}">
                                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>

                            <!-- Modal Body -->
                            <form action="{{ route('order.index') }}" method="get">
                                <div class="space-y-4">
                                    <!-- Select/Deselect Buttons -->
                                    <div class="flex justify-between mb-4">
                                        <button type="button" id="selectAll"
                                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors duration-300 ease-in-out">
                                            Select All
                                        </button>
                                        <button type="button" id="deselectAll"
                                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition-colors duration-300 ease-in-out">
                                            Deselect All
                                        </button>
                                    </div>

                                    @foreach ($carts as $cart)
                                        <div class="flex items-center mb-2">
                                            <input type="checkbox" name="carts[]" id="cart{{ $cart->product->id }}"
                                                value="{{ $cart->id }}" class="mr-2">
                                            <label for="cart{{ $cart->product->id }}"
                                                class="text-gray-800 dark:text-white">
                                                {{ $cart->product->name }}
                                            </label>
                                        </div>
                                    @endforeach

                                    <!-- Display Count of Selected Items -->
                                    <p class="text-gray-800 dark:text-white">Selected items: <span
                                            id="selectedCount">0</span></p>
                                </div>
                                <button type="submit"
                                    class="mt-4 w-full bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors duration-300 ease-in-out">
                                    Submit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Include Compiled JavaScript File -->
                <script src="{{ asset('js/order.js') }}"></script>

            </div>
        @else
            <p class="text-center text-gray-500 dark:text-gray-400 text-xl py-8">No items in the cart.</p>
    @endif
</x-frontend-layout>
