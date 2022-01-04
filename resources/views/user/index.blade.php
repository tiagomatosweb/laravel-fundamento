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
    @include('user.heading')
    {{--    @includeIf('user.heading')--}}
    {{--    @includeWhen(true, 'user.heading')--}}
    {{--    @includeUnless(false, 'user.heading')--}}
    {{--    @includeFirst(['user.heading2', 'user.heading'])--}}

    @foreach($users as $user)
        {{ $user->id }} - {{ $user->name }} ({{ $user->email }}) <br>
    @endforeach
</body>
</html>
