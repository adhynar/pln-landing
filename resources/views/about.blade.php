@extends('layouts.main')

@section('title', 'Landing Page | Home')

@section('container')
    @include('includes.header')
    <div id="content" class="w-full min-h-screen bg-linear-to-b from-white from-20% via-[#26E1E4CC] via-50% to-[#0C4777] to-100% flex flex-col items-center">
        <div id="about" class="w-[90%] p-4 flex flex-wrap gap-6 lg:gap-0">
            <div class="w-full lg:w-1/2">
                <h1 class="text-[#017595] text-6xl font-bold pb-6 border-b-8 border-yellow-200 lg:max-w-[300px]">Tentang Proyek</h1>
            </div>
            <div class="w-full lg:w-1/2 text-lg font-semibold">
                <p class="mb-6">Virtual Tour Pembangkit ini dikembangkan untuk mendukung kegiatan <span class="text-blue-400">Media Gathering</span> yang diselenggarakan oleh PLN Unit Induk Distribusi Jawa Timur.</p>
                <p>Proyek ini dirancang untuk memberikan pengalaman interaktif dan immersive melalui <span class="text-blue-400">teknologi Virtual Tour Street View 3D</span>, sehingga pengguna dapat memahami lebih dekat operasional pembangkit Energi Baru Terbarukan (EBT) yang berada di wilayah kerja Jawa Timur.</p>
            </div>
        </div>

        <div id="slider" class="w-[90%] relative" x-data="slideshow()" x-init="init()">
            <!-- Item List -->
            <div id="list" class="w-full p-8">
                <div class="slider-item bg-[#017595] w-full flex flex-wrap rounded-2xl">
                    <div class="w-full lg:w-1/2 p-8">
                        <div class="mb-6">
                            <h1 class="text-4xl text-white font-bold">PLTSa Benowo</h1>
                            <h3 class="text-2xl text-[#F6E72E]">-Surabaya</h3>
                        </div>
                        <div>
                            <p class="text-white text-xl">Dikelola oleh <span class="font-semibold">PT Sumber Organik</span>, PLTSa Benowo merupakan pembangkit listrik tenaga sampah yang berlokasi di Kota Surabaya. Pembangkit ini memanfaatkan sampah sebagai bahan bakar dengan kapasitas XXXX MW, mendukung pengurangan sampah kota dan meningkatkan kontribusi energi hijau.</p>
                        </div>
                    </div>
                    <div class="w-full aspect-2/1 lg:w-1/2">
                        <img src="{{ asset('img/pltsa-benowo.png') }}" alt="" class="w-full h-full object-cover rounded-b-2xl lg:rounded-r-2xl">
                    </div>
                </div>
                <div class="slider-item bg-[#017595] w-full flex flex-wrap rounded-2xl">
                    <div class="w-full lg:w-1/2 p-8">
                        <div class="mb-6">
                            <h1 class="text-4xl text-white font-bold">PLTSP Ijen</h1>
                            <h3 class="text-2xl text-[#F6E72E]">-Situbondo</h3>
                        </div>
                        <div>
                            <p class="text-white text-xl">Dikelola oleh <span class="font-semibold">PT Sumber Organik</span>, PLTSa Benowo merupakan pembangkit listrik tenaga sampah yang berlokasi di Kota Surabaya. Pembangkit ini memanfaatkan sampah sebagai bahan bakar dengan kapasitas XXXX MW, mendukung pengurangan sampah kota dan meningkatkan kontribusi energi hijau.</p>
                        </div>
                    </div>
                    <div class="w-full aspect-2/1 lg:w-1/2">
                        <img src="{{ asset('img/pltsa-situbondo.png') }}" alt="" class="w-full h-full object-cover rounded-b-2xl lg:rounded-r-2xl">
                    </div>
                </div>
            </div>
            
            <!-- Slider Controller -->
            <div class="w-full h-full flex justify-between absolute top-0">
                <x-slider-button mode="prev" x-on:click="prev()"></x-slider-button>
                <x-slider-button mode="next" x-on:click="next()"></x-slider-button>
            </div>
        </div>
        @include('includes.contact')
        @include('includes.footer')
    </div>
    <script>
        const slider = document.querySelector('#slider')
        const sliderItem = document.querySelectorAll('.slider-item')
        let i = 0;

        sliderItem.forEach(item => {
            item.setAttribute("x-show", `current == ${i}`);
            i++;
        });

        document.addEventListener('alpine:init', () => {

            Alpine.data('slideshow', () => ({
                current: 0,
                items: 0,
                timer: null,
                interval: 4000,

                init(){
                    this.items = this.$el.querySelectorAll('.slider-item').length;
                    this.startAuto()
                },
                
                prev(){
                    // this.current = (this.current + 1) % this.items;
                    this.current <= 0 ? this.current = this.items-1 : this.current--
                    this.startAuto()
                },
                
                next(){
                    // this.current = (this.current - 1 + this.items) % this.items;
                    this.current == (this.items-1) ? this.current = 0 : this.current++
                    this.startAuto()
                },

                startAuto(){
                    this.stopAuto();
                    this.timer = setInterval(() => {
                        this.next()
                    }, this.interval);
                },

                stopAuto(){
                    if (this.timer) clearInterval(this.timer);
                }
            }));
        });
    </script>
@endsection  