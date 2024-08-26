<x-frontend-layout>
    <div class="container grid grid-cols-5">
        <div class="col-span-1">
            <div>
                <x-frontend-user-sidebar />
            </div>
        </div>
        <div class="col-span-4 pt-5 text-lg space-y-2">
            <form action="{{ route('address.update', $address->id) }}" method="POST">
                @method('put')
                @csrf
                <div class="grid grid-cols-2">
                    <div class="py-3 col-span-1 flex items-center gap-3">

                        <div class=" flex items-center gap-3">
                            <label for="title"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title</label>
                            <input placeholder="e.g. Home" type="text" class="rounded-lg" name="title"
                                id="title" value="{{ $address->title }}">
                        </div>
                        @error('title')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="py-3 col-span-1 flex items-center gap-3">
                        <div class=" flex items-center gap-3">
                            <label for="province"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Province</label>
                            <input placeholder="e.g. province-1" type="text" class="rounded-lg" name="province"
                                value="{{ $address->province }}" id="province">
                        </div>
                        @error('province')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="py-3 col-span-1 flex items-center gap-3">
                        <div class=" flex items-center gap-3">
                            <label for="city"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">City</label>
                            <input placeholder="e.g. dharan" type="text" class="rounded-lg" name="city"
                                value="{{ $address->city }}" id="city">
                        </div>
                        @error('city')
                            <span class="text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="py-3 col-span-1">
                        <div class=" flex items-center gap-3">
                            <label for="ward"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Ward</label>
                            <input placeholder="e.g. ward-1" type="text" class="rounded-lg" name="ward"
                                value="{{ $address->ward }}" id="ward">
                        </div>
                        @error('ward')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="py-3 col-span-1 flex items-center gap-3">
                        <label for="address_note"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Address Note</label>
                        <input placeholder="e.g. Near statue" type="text" class="rounded-lg" name="address_note"
                            value="{{ $address->address_note }}" id="address_note">
                    </div>

                </div>

                <div class="py-3 col-span-1 flex items-center gap-3">
                    <button type="submit"
                        class="text-main text-md border border-[#2bbb2b] px-4 py-1 rounded-md bg-[#2bbb2b]">Submit</button>
                </div>
            </form>
        </div>

    </div>
</x-frontend-layout>
