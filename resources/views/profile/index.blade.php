@extends('layouts.app')

@section('title')Профиль@endsection

@section('css')
@vite(['resources/css/profile/client.css'])
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('components.sidebar')
            @if(auth()->user()->hasRole('user'))
                @include('profile.client.index')

            @endif
        </div>
    </div>
@endsection

@section('js')
    @vite(['resources/js/profile/client-index.js', 'resources/js/profile/client-reviews.js'])
@endsection
