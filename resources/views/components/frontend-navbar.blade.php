<div>
    <nav class="py-1 bg-primary">
        <div class="flex justify-between items-center container">
            <div>
                <a href="{{ route('home') }}">
                    <img width="200" src="/images/floor.jpg" alt="">
                </a>
            </div>

            <div class="flex-grow">
                <form action="{{ route('search') }}" method="get">
                    <input class="w-[60%] ml-16 m-auto" type="text" name="q" id="search">
                    <button
                        class="hover:text-black font-bold hover:bg-white border py-2 px-4 text-white bg-[#009900]">Compare</button>

                </form>
            </div>

            <div class="space-x-2">
                @if (auth()->check())
                    <a class="text-white" href="{{ route('cart.index') }}"><i
                            class="fa-solid fa-cart-shopping"></i>({{ $carts->count() }})</a>
                    <a href="{{ route('dashboard') }}"><i class="fa-solid fa-user text-white"></i></a>
                @else
                    <a class="text-main text-md border border-[#2bbb2b] px-2 py-1 rounded-md bg-[#2bbb2b]"
                        href="{{ route('register') }}">SignUp</a>
                    <a class="text-main text-md border border-[#ffcc33] px-4 py-1 rounded-md bg-[#ffcc33]"
                        href="{{ route('login') }}">Login</a>
                @endif
            </div>
        </div>
    </nav>
</div>
