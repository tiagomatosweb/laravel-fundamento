<div>
    <h1>Lista de usuários</h1>

    @foreach($users as $user)
        {{ $user->id }} {{ $user->name }} ({{ $user->email }}) <br>
    @endforeach
</div>
