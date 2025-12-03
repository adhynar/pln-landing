@extends('layouts.main')

@section('title', 'Landing Page | Home')

@section('container')
    @include('includes.header')
    <div id="content" class="w-full min-h-screen bg-linear-to-b from-white from-20% via-[#26E1E4CC] via-50% to-[#0C4777] to-100% flex flex-col items-center">
        @include('includes.hero')
        @include('includes.vr-menu')
        @include('includes.contact')
        @include('includes.footer')
    </div>
@endsection  