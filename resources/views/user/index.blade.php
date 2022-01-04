

@extends('layouts.default')

@section('title', 'Lista de usuários')

@section('content')
    <x-form.button
        type="submit"
        user-permission="deletar"
        name="Salvar"
        text-color="primary"
        :is-red="true"
    >
    </x-form.button>
    <x-user.user-list
        :users="$users"
        card-class="warning"
        type="card"
        class="pt-5"
        data-user-id="10"
    ></x-user.user-list>
@endsection
