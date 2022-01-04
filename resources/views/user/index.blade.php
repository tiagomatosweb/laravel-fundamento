<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
    >
    <meta
        http-equiv="X-UA-Compatible"
        content="ie=edge"
    >
    <title>User</title>
</head>
<body>
    <h1>Usuários</h1>
    {{ count($users) }} <br>

    @if(count($users) === 1)
        Eu tenho 1 usuário
    @elseif(count($users) > 1)
        Eu tenho vários usuários
    @else
        Eu não tenho usuários
    @endif

    <br><br>

    @unless(count($users))
        Eu não tenho usuários
    @endunless

    <br><br>

    @isset($users)
        Variável users existe
    @endisset

    <br><br>

    @empty($users)
        Variável users está vazia
    @endempty










</body>
</html>
