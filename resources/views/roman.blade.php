@extends('layouts.app')

@section('content')
    <div id="app" class="roman-ui-wrapper"></div>
@endsection

@vite('resources/js/app.js')

<style>
    .roman-ui-wrapper {
        max-width: 600px;
        margin: 3rem auto;
        padding: 2rem;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        font-family: 'Segoe UI', sans-serif;
    }
</style>
