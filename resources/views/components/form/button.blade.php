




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

    @if ($attributes->has('text-color'))
        <div class="{{ $attributes->get('text-color') }}">
            {{ $name }}
        </div>
    @else
       {{ $name }}
    @endif

</button>
