




<button
    {{
        $attributes
        ->class(['btn', 'btn-danger' => $isRed])
        ->merge(
            ['type' => 'button', 'user-permission' => $attributes->prepends('salvar')])
    }}
>
    {{--    {{--}}
    {{--        $attributes->filter(function($vl, $key) {--}}
    {{--            return $key === 'type';--}}
    {{--        })--}}
    {{--    }}--}}

    {{--    {{--}}
    {{--        $attributes->whereStartsWith('user-')--}}
    {{--    }}--}}

    <div class="{{ $attributes->whereStartsWith('text-color')->first() }}">
        {{ $name }}
    </div>
</button>
