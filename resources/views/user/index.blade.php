

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('sidebar')
    @parent
    <ul>
        <li>Menu 1</li>
        <li>Menu 2</li>
        <li>Menu 3</li>
    </ul>
@endsection

@section('content')
    @each('user.user', $users, 'user')
@endsection


{{--@include('heading', [--}}
{{--    'title' => 'Usuários'--}}
{{--])--}}

