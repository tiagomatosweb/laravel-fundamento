
<div {{ $attributes }}>
    <h1>Lista de usuários</h1>
    @if($type === 'lista')
        <ul class="list-group">
            @foreach($users as $user)
            <li class="list-group-item">
                {{ $user->id }} {{ $user->name }} ({{ $user->email }})
            </li>
            @endforeach
        </ul>
    @elseif($type === 'card')
        @foreach($users as $user)
        <div class="card shadow mb-2 bg-{{ $isSelected($user->id) ? 'info' : $cardClass }}">
            <div class="card-body">
                {{ $user->id }} {{ $user->name }} ({{ $user->email }})
            </div>
        </div>
        @endforeach
    @endif
</div>
