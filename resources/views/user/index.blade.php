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

    @switch(count($users))
        @case(1)
            Eu tenho 1 usuário
            @break
        @case(5)
            Eu tenho 5 usuários
            @break
        @case(10)
            Eu tenho 10 usuários
            @break
        @default
            Eu não tenho usuários
    @endswitch
</body>
</html>









