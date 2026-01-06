<h1>Hello World</h1>
<h1>Control Structures Statements</h1>
@if (1 != 1)
    Its True
@else
    Its false
@endif

<br>

@unless (2 == 1)
    Its Ok
@endunless

<br>

@php
    $a = 5;
    $b = 10;
    $arrayName = [0, 1, 2, 3, 4, 5];
    $arrayName2 = [];
@endphp

@isset($a)
    Yes
@endisset

@empty($c)
    Nothing here
@endempty

<br>

@for ($i = 0; $i < 5; $i++)
    {{ $i }}
    <br>
@endfor

<br>

@while ($a < 10)
    <h5>{{ $a++ }} </h5>
@endwhile


@foreach ($arrayName as $data)
    {{ $data }}
@endforeach

@forelse ($arrayName2 as $data)
    {{ $data }}
@empty
    Array is empty
@endforelse
