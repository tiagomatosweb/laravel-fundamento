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

    @for($i = 0; $i <= count($users); $i++)
        {{ $i }}
    @endfor

    <br><br>

    @foreach($users as $user)
        {{ $user->name }} ({{ $user->email }}) <br>
    @endforeach

    <br><br>

    @forelse($users as $user)
        {{ $user->name }} ({{ $user->email }}) <br>
    @empty
        Nenhum usuário encontrado
    @endforelse

    <br><br>

    <?php $j = 1; ?>
    @while($j <= 10)
      {{ $j++ }}
    @endwhile

    <br><br><br><br>









</body>
</html>
