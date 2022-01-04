





<button
    {{
        $attributes
        ->class(['btn', 'btn-danger' => $isRed])
        ->merge(
            ['type' => 'button', 'user-permission' => $attributes->prepends('salvar')])
    }}
>
    {{ $name }}
</button>
