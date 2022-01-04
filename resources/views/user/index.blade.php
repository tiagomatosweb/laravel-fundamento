

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    <x-user.user-list
        :users="$users"
        card-class="warning"
        type="card"
    ></x-user.user-list>
@endsection
