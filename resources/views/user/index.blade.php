

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    <x-user.user-list
        :users="$users"
        type="lista"
    ></x-user.user-list>
@endsection
