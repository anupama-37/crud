<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('adds')}}" method="post">
        @csrf 
        Name: <input type="text" name="name" id="name" placeholder="Enter Your Name">
        <br>
        @error('name')
        {{$message}}
        @enderror
        <br>
        Age: <input type="number" name="age" id="age" placeholder="Enter Your Age">
        <br>
        @error('age')
        {{$message}}
        @enderror
        <br>
        Place: <input type="text" name="place" id="place" placeholder="Enter Your Place">
        <br>
        @error('place')
        {{$message}}
        @enderror
        <br>
        Phone: <input type="number" name="phone" id="phone" placeholder="Enter Your Phone">
        <br>
        @error('phone')
        {{$message}}
        @enderror
        <br>
        Email: <input type="text" name="email" id="email" placeholder="Enter Your Email">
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
        <button>Submit</button>
        <a href="{{url('logpage')}}">Login</a>
    </form>
</body>
</html>