<div id="header" class="w-full bg-white flex justify-between p-10 items-center mb-10">
    <div class="">
        <img src="{{ asset('img/Logo_PLN.png') }}" class="w-40" alt="">
    </div>
    <div class="hidden lg:flex items-center gap-6 text-2xl">
        <a href="/" class="py-3 px-10 hover:bg-blue-400 rounded-full">Home</a>
        <a href="/about" class="py-3 px-10 hover:bg-blue-400 rounded-full">About</a>
        <a href="#contact" class="py-3 px-10 hover:bg-blue-400 rounded-full">Contact</a>
    </div>
    <!-- Responsive Menu -->
    <div class="relative lg:hidden" x-data="{showMenu: false}">
        <x-humberger-menu x-on:click="showMenu = !showMenu"></x-humberger-menu>
        <div class="absolute top-0 right-0 translate-y-12 flex bg-blue-500 flex-col min-w-[200px] p-6 gap-6 rounded-xl" x-show="showMenu">
            <a href="" class="text-white text-2xl">Home</a>
            <a href="" class="text-white text-2xl">About</a>
            <a href="" class="text-white text-2xl">Contact</a>
        </div>
    </div>
</div>