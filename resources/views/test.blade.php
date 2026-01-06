<h1>Hello1</h1>
@php
    $b=10;
    $arrdata =  array(0,1,2,3,4,5);
    $arrdata1 =  array();
@endphp

{{-- @if (1!=1)
    true
@else
    false
@endif

@unless (2==1)
    It's False
@endunless

@isset($a)
    It's True
@endisset
<br>
@for ($i=0;$i<5;$i++)
   <h5> {{$i}} </h5> 
@endfor

@while ($b<20)
{{$b++}}    
@endwhile --}}

@foreach ($arrdata as $var)
{{$var}}    
@endforeach

@forelse ( $arrdata1 as $var )
    {{$var}}   
@empty
    There is not data.
@endforelse