<div class="w-full h-[250px] lg:max-w-[32%] lg:h-auto aspect-square relative">
    {{ $cardImage }}
    <div class="absolute rounded-4xl top-0 w-full h-full bg-slate-500/60">
        <div class="h-full flex flex-col py-4 px-6 justify-between">
            <div class="flex justify-end">
                <img src="{{ asset('img/360-vr.png') }}" alt="" class="w-25">
            </div>
            <div class="">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>