@extends('layouts.firm')

@section('content')
    <div class="min-h-screen bg-sv-fondo font-sans text-sv-navy-800 antialiased scroll-smooth">
        @include('firm.partials.header')
        @include('firm.partials.hero')
        @include('firm.partials.clients')
        @include('firm.partials.differentiators')
        @include('firm.partials.areas')
        @include('firm.partials.software')
        @include('firm.partials.team')
        @include('firm.partials.cta')
        @include('firm.partials.tools')
        @include('firm.partials.advisory')
        @include('firm.partials.manifesto')
        @include('firm.partials.ualdo')
        @include('firm.partials.faq')
        @include('firm.partials.contact')
        @include('firm.partials.footer')
    </div>
@endsection
