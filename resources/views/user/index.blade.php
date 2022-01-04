

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    <x-user.user-list
        :users="$users"
        card-class="warning"
        type="card"
        class="pt-5"
        data-user-id="10"
    ></x-user.user-list>
@endsection
