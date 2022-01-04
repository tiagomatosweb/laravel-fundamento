

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    <x-user.user-list
        type="card"
    ></x-user.user-list>
@endsection
