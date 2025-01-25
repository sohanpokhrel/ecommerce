<x-frontend-layout>
    {{-- Products --}}
    <section>
        <div class="container px-full">
            @if (count($products) > 0)
                <h1 class="py-10 pb-5 text-2xl font-semibold text-center primary">Products</h1>
            @endif
            <div class="container py-5 mx-auto">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8">
                    @foreach ($products as $product)
                        @if ($product->store->status == 'active')
                            <div data-modal-target="cart{{ $product->id }}" data-modal-toggle="cart{{ $product->id }}"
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
                                        @if (!empty($product->discount_percent))
                                            @php
                                                $discount =
                                                    ($product->selling_price * $product->discount_percent) / 100;

                                                $price = $product->selling_price - $discount;
                                            @endphp
                                            <p class="mt-2 text-lg font-semibold text-gray-600">
                                                Rs.{{ $price }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Main modal -->
                            <div id="cart{{ $product->id }}" tabindex="-1" aria-hidden="true"
                                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                <div class="relative w-full max-w-md max-h-full p-4">
                                    <!-- Modal content -->
                                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                        <!-- Modal header -->
                                        <div
                                            class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                                            <h3 class="text-lg font-semibold primary">
                                                Add to cart
                                            </h3>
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
                                        <!-- Modal body -->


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
                                                    class="text-center
                                                    font-semibold m-auto px-6 py-2 rounded border border-[#2bbb2b] mt-5
                                                    bg-primary text-white hover:bg-[#2bbb2b] hover:text-black">
                                                    Submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>`
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>

            </div>
        </div>
    </section>
    {{-- Products --}}






    {{-- Vendor request start --}}
    <div class="container">
        <div class="flex flex-col">
            <h1 class="w-1/2 m-auto text-2xl font-semibold text-center">
                List your Restaurant or Store at Floor Digital Pvt. Ltd.!
                Reach 1,00,000 + new customers.
            </h1>



            <!-- Modal toggle -->
            <button data-modal-target="vendor_request" data-modal-toggle="vendor_request"
                class="text-center font-semibold m-auto px-6 py-2 rounded border border-[#2bbb2b] mt-5 bg-primary text-white hover:bg-[#2bbb2b] hover:text-black"
                type="button">
                Send a Request
            </button>
        </div>

        <!-- Main modal -->
        <div id="vendor_request" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative w-full max-w-md max-h-full p-4">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-[#2bbb2b] dark:text-white">
                            Welcome to Floor Digital Pvt. Ltd.
                        </h3>
                        <button type="button"
                            class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-hide="vendor_request">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form action="{{ route('vendor_request') }}" method="POST" class="p-4 md:p-5">
                        @csrf
                        @method('POST')
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2">
                                <label for="vendor_name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Your Name<span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="vendor_name" id="vendor_name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. Sohan Pokhrel" required value="{{ old('vendor_name') }}">
                                @error('vendor_name')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="store_name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Store name<span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="store_name" id="store_name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. Floor Digital" required value="{{ old('store_name') }}">
                                @error('store_name')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_phone"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Phone<span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="vendor_phone" id="vendor_phone"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. 9844512345" required value="{{ old('vendor_phone') }}">
                                @error('vendor_phone')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_email"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Email<span class="text-red-600">*</span>
                                </label>
                                <input type="email" name="vendor_email" id="vendor_email"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. your@gmail.com" required value="{{ old('vendor_email') }}">
                                @error('vendor_email')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_address"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Store Address<span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="vendor_address" id="vendor_address"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. Dharan-1, Sunsari" required
                                    value="{{ old('vendor_address') }}">
                                @error('vendor_address')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-span-2">
                                <label for="store_description"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Description<span class="text-red-600">*</span>
                                </label>
                                <textarea id="store_description" name="store_description" rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Write a short store description">{{ old('store_description') }}</textarea>
                                @error('store_description')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button type="submit"
                            class="text-center font-semibold m-auto px-6 py-2 rounded border border-[#2bbb2b] mt-5 bg-primary text-white hover:bg-[#2bbb2b] hover:text-black">
                            Send Request
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>
    {{-- Vendor request end --}}

</x-frontend-layout>
