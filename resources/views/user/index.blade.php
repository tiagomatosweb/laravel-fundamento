

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    @each('user.user', $users, 'user')
@endsection
