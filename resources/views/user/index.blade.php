

@extends('layouts.default')

@section('content')
    @each('user.user', $users, 'user')
@endsection


{{--@include('heading', [--}}
{{--    'title' => 'Usuários'--}}
{{--])--}}

