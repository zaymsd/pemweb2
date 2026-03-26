@extends('layouts.master')

@section('content')

    @include('pages.landing.partials.hero')

    <section class="py-5" style="background-color: transparent;">
        <div class="mt-2 mb-5">
            @include('pages.landing.partials.specs')
        </div>
    </section>

    <section class="py-5" style="background-color: transparent;">
        <div class="mt-2 mb-5">
            @include('pages.landing.partials.features')
        </div>
    </section>

@endsection
