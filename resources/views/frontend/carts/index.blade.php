<x-frontend-layout>
    @if (!empty($carts))
        <div class="container mx-auto px-4 py-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                SN
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Image
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Product
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Notes
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Qty
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Rate (Rs.)
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Amt (Rs.)
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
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
                                $quantity = $cart->qty;
                                $amount = $rate * $quantity;
                                $totalAmount += $amount;
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img
                                        class="w-16 h-16 object-cover rounded-md"
                                        src="{{ asset($product->image) }}"
                                        alt="{{ $product->name }}">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $product->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ Str::limit($product->description, 30, '...') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ number_format($rate, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ number_format($amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <form action="">
                                        <a href="{{route('cart.edit', $cart->id)}}"
                                       class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        Order
                                    </a>
                                       <button class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"> Delete</button>
                                    </form>
                                </td>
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
                        Grand Total: Rs. {{ number_format($totalAmount , 2) }}
                    </div>
                </div>
                <div class="mt-6">
                    <a href="#"
                       class="block w-full max-w-xs mx-auto py-2 px-4 text-center text-white bg-green-500 hover:bg-green-600 rounded-md shadow-sm transition-colors">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <p class="text-center text-gray-500 dark:text-gray-400 py-8">No items in the cart.</p>
    @endif
</x-frontend-layout>
