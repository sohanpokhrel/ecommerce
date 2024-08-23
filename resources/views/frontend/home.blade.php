<x-frontend-layout>



    {{-- Products --}}
    <section class="py-10">
        <div class="container">
            <h2 class="text-center primary text-2xl font-semibold pb-5">Products</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">

                <div>
                    <div class="container mx-auto py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach ($products as $product)
                                <div data-modal-target="cart{{ $product->id }}"
                                    data-modal-toggle="cart{{ $product->id }}"
                                    class="grid col-span-1 h-full bg-gray-200 py-4 px-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                                    <img src="{{ asset($product->image) }}" class="w-full" alt="null">
                                    <h1 class="text-2xl font-bold text-gray-800">{{ $product->name ?? 'Product Name' }}
                                    </h1>


                                    <div class="flex items-center gap-2">
                                        <div>
                                            @if ($product->discount_percent == 0)
                                                <p class="text-lg font-semibold text-gray-600 mt-2">
                                                    {{ $product->selling_price ?? 'Price' }}
                                                </p>
                                            @else
                                                <p class="text-lg text-red-600 font-semibold mt-2 line-through">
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
                                                <p class="text-lg font-semibold text-gray-600 mt-2">
                                                    Rs.{{ $price }}</p>
                                            @endif
                                        </div>
                                    </div>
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
                                                    Add to cart
                                                </h3>
                                                <button type="button"
                                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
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
                                                        value="1" max="9">
                                                    <button type="submit" class="primary-btn">
                                                        Submit
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Products --}}






    {{-- Vendor request start --}}
    <div class="container">
        <div class="flex flex-col">
            <h1 class="w-1/2 m-auto text-2xl text-center font-semibold">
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
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-[#2bbb2b] dark:text-white">
                            Welcome to Floor Digital Pvt. Ltd.
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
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
                        <div class="grid gap-4 mb-4 grid-cols-2">
                            <div class="col-span-2">
                                <label for="vendor_name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your Name<span
                                        class="text-red-600">*</span></label>
                                <input type="text" name="vendor_name" id="vendor_name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. Sohan Pokhrel" required="">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="store_name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Store
                                    name<span class="text-red-600">*</span></label>
                                <input type="text" name="store_name" id="store_name"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. Floor Digital" required="">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_phone"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Phone<span
                                        class="text-red-600">*</span></label>
                                <input type="text" name="vendor_phone" id="vendor_phone"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. 9844512345" required="">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_email"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email<span
                                        class="text-red-600">*</span></label>
                                <input type="email" name="vendor_email" id="vendor_email"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. your@gmail.com" required="">
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <label for="vendor_address"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Store
                                    Address<span class="text-red-600">*</span></label>
                                <input type="text" name="vendor_address" id="vendor_address"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="e.g. dharan-1,sunsari" required="">
                            </div>
                            <div class="col-span-2">
                                <label for="store_description"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Description<span class="text-red-600">*</span></label>
                                <textarea id="store_description" name="store_description" rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Write a short store description"></textarea>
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
