<x-frontend-layout>
    <div class="container grid grid-cols-5">
        <div class="col-span-1">
            <div>
                <x-frontend-user-sidebar />
            </div>
        </div>
        <div class="col-span-4 pt-5 text-lg space-y-5">

            <div class="py-4">
                <a href="{{ route('address.create') }}"
                    class="text-main text-md border border-[#2bbb2b] px-4 py-2 rounded-md bg-[#2bbb2b]">Add Address</a>

            </div>
            @foreach ($addresses as $address)
                <div id="h{{ $address->id }}" data-accordion="collapse">
                    <h2 id="h{{ $address->id }}-heading-1">
                        <button type="button"
                            class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 rounded-t-xl focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3"
                            data-accordion-target="#h{{ $address->id }}-body-1" aria-expanded="false"
                            aria-controls="h{{ $address->id }}-body-1">
                            <span>{{ $address->title }}</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h2>
                    <div id="h{{ $address->id }}-body-1" class="hidden"
                        aria-labelledby="h{{ $address->id }}-heading-1">
                        <div class="text-sans text-sm p-5 border border-b-0 border-gray-200 dark:border-gray-700 dark:bg-gray-900">
                            <h5><span class="font-bold">Title: </span>{{ $address->title }}</h5>
                            <h5><span class="font-bold">Province: </span>{{ $address->province }}</h5>
                            <h5><span class="font-bold">City: </span>{{ $address->city }}</h5>
                            <h5><span class="font-bold">Ward: </span>{{ $address->ward }}</h5>
                            <h5><span class="font-bold">Address Note: </span>{{ $address->address_note }}</h5>
                            <h5 class="py-3"><span class="font-bold">Action: </span>
                                <form action="{{route('address.destroy', $address->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('address.edit', $address->id) }}"
                                        class="text-white bg-yellow-400 px-4 py-1 rounded-md"><i class="fa-solid fa-pen"></i></a>
                                    <button type="submit" class="text-white bg-red-600 px-4 py-1 rounded-md"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </h5>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-frontend-layout>
