@if ($data==null)
    Than data is required.
@else
    Hello, <h1>{{$data}}</h1> ,
    <i>
    This is to verify that you are accepting the policies of company, Mr. {{$data}}
</i>
    @endif

