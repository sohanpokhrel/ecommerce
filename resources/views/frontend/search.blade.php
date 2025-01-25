<x-frontend-layout>
    <div class="container">
        <h1 class="py-6 pb-5 text-2xl font-semibold text-center">Search Results</h1>

        @if ($products->isEmpty())
            <div class="flex justify-center">
                <p>No products found for "{{ $query }}".</p>
            </div>
        @else
            <p>Results for "{{ $query }}":</p>

            <div class="container py-5 mx-auto">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8">
                    @if ($products->isEmpty())
                        <p>No products found for "{{ $query }}".</p>
                    @else
                        @foreach ($products as $product)
                            @if ($product->store->status == 'active')
                                <div data-modal-target="cart{{ $product->id }}"
                                    data-modal-toggle="cart{{ $product->id }}"
                                    class="grid col-span-2 px-6 py-4 transition-shadow duration-300 bg-gray-200 rounded-lg shadow-md hover:shadow-xl">
                                    <img src="{{ asset($product->image) }}" class="w-full" alt="null">
                                    <h1 class="text-2xl font-bold text-gray-800">{{ $product->name ?? 'Product Name' }}
                                    </h1>

                                    <div class="flex items-center gap-2">
                                        <div>
                                            @if ($product->discount_percent == 0)
                                                <p class="mt-2 text-lg font-semibold text-gray-600">
                                                    {{ $product->selling_price ?? 'Price' }}
                                                </p>
                                            @else
                                                <p class="mt-2 text-lg font-semibold text-red-600 line-through">
                                                    {{ $product->selling_price ?? 'Price' }}
                                                </p>
                                            @endif
                                        </div>

                                        <div>
                                            @php
                                                $price = $product->selling_price;
                                                if (!empty($product->discount_percent)) {
                                                    $discount =
                                                        ($product->selling_price * $product->discount_percent) / 100;
                                                    $price = $product->selling_price - $discount;
                                                }
                                            @endphp
                                            <p class="mt-2 text-lg font-semibold text-gray-600">
                                                Rs.{{ $price }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div id="cart{{ $product->id }}" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative w-full max-w-md max-h-full p-4">
                                        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                            <div
                                                class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                                                <h3 class="text-lg font-semibold primary">Add to cart</h3>
                                                <button type="button"
                                                    class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto dark:hover:bg-gray-600 dark:hover:text-white"
                                                    data-modal-toggle="cart{{ $product->id }}">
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

                                            <form class="p-4 md:p-5" action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <div class="space-y-4">
                                                    <input type="text" name="price" id="price"
                                                        value="{{ $price }}" hidden>
                                                    <input type="text" name="product_id" id="product_id"
                                                        value="{{ $product->id }}" hidden>
                                                    <input type="number" name="qty" id="qty" min="1"
                                                        value="1" max="99">
                                                    <button type="submit"
                                                        class="text-center font-semibold m-auto px-6 py-2 rounded border border-[#2bbb2b] mt-5 bg-primary text-white hover:bg-[#2bbb2b] hover:text-black">
                                                        Submit
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>

            {{ $products->links() }}

        @endif
    </div>
</x-frontend-layout>
