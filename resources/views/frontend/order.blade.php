<x-frontend-layout>

    <div class="bg-gray-100 font-sans">

        <!-- Header -->
        <header class="bg-green-500 text-white py-4 shadow-md">
            <div class="container mx-auto text-center">
                <h1 class="text-3xl font-bold">Product Store</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-10">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Product Details</h2>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                                <tr>
                                    <th class="py-3 px-4 border-b">Attribute</th>
                                    <th class="py-3 px-4 border-b">Value</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800 text-sm">
                                <tr>
                                    <td class="py-3 px-4 border-b font-medium">Product Name</td>
                                    <td class="py-3 px-4 border-b">Amazing Product</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 border-b font-medium">Original Price</td>
                                    <td class="py-3 px-4 border-b">$200.00</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 border-b font-medium">Discount</td>
                                    <td class="py-3 px-4 border-b">20%</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 border-b font-medium">Discount Amount</td>
                                    <td class="py-3 px-4 border-b">$40.00</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 border-b font-medium">Final Selling Price</td>
                                    <td class="py-3 px-4 border-b text-green-600 font-semibold">$160.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <button class="w-full py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition duration-300 ease-in-out">
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-frontend-layout>
