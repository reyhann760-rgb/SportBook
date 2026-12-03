@extends('layouts.base')

@section('body')
    @hasSection('hero')
        @include('partials.navbar')
        @yield('hero')
    @else
        <div class="relative pt-24">
            @include('partials.navbar')
        </div>
    @endif

    <main class="relative z-20">
        @yield('content')
    </main>

    @include('partials.footer')
@endsection
