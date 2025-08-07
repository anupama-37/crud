<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('logadds')}}" method="post">
        @csrf 
        Email: <input type="email" name="email" id="email" placeholder="Enter Your Email">
        <br>
        @error('email')
        {{$message}}
        @enderror
        <br>
        Password: <input type="password" name="password" id="password" placeholder="Enter Your Password">
        <br>
        @error('password')
        {{$message}}
        @enderror
        <br>
        <button>Submit</button>
    </form>
</body>
</html>