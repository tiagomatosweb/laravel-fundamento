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

    @foreach($users as $user)
        @if($user->id === 2)
            @continue
        @endif

        {{ $user->id }} - {{ $user->name }} ({{ $user->email }}) <br>

        @if($user->id === 5)
            @break
        @endif
    @endforeach









</body>
</html>
