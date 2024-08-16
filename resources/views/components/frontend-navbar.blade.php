<div>
    <nav class="py-1 bg-primary">
        <div class="flex justify-between items-center container">
            <div>
                <img width="200" src="{{asset($company->logo ?? '')}}" alt="">
            </div>

            <div class="flex-grow">
                <input class="w-[60%] ml-16 m-auto" type="text" name="search" id="search">
                <button class="hover:text-black font-bold hover:bg-white border py-2 px-4 text-white bg-[#009900]">Compare</button>
            </div>

            <div class="space-x-2">
                <a class="text-main text-md border border-[#2bbb2b] px-2 py-1 rounded-md bg-[#2bbb2b]" href="{{ route('register') }}">SignUp</a>
                <a class="text-main text-md border border-[#ffcc33] px-4 py-1 rounded-md bg-[#ffcc33]" href="{{ route('login') }}">Login</a>
            </div>
        </div>
    </nav>
</div>
