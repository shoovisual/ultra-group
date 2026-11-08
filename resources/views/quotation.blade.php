@extends('layouts.master')

@section('title', 'Quotation '.$quote->reference.' — Ultra Solutions')

@section('content')
    <main class="bg-off-white">
        <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8 lg:py-16">
            @if ($errors->any())
                <p class="mb-4 bg-white px-4 py-3 text-sm text-[#b42318]">{{ $errors->first() }}</p>
            @endif
            @include('partials.quotation-card', ['showTools' => true])
        </div>
    </main>
@endsection
