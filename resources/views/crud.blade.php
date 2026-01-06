<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    <form action="{{ route('insert') }}" method="post">
        @csrf 
        {{-- To Stop Cross Site Scripting Forgery --}}
        <input type="email" name="email" id="email">
        <input type="contact" name="contact" id="contact">
        <input type="address" name="address" id="address">
        <input type="submit" value="Insert">
`
    </form>

</body>

</html>
