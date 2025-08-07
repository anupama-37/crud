<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('update',[$res->id])}}" method="post">
        @csrf 
        Name: <input type="text" name="name" id="name" placeholder="Enter Your Name" value="{{$res->name}}">
        <br>
        <br>
        Age: <input type="number" name="age" id="age" placeholder="Enter Your Age" value="{{$res->age}}">
        <br>
        <br>
        Place: <input type="text" name="place" id="place" placeholder="Enter Your Place" value="{{$res->place}}">
        <br>
        <br>
        Phone: <input type="number" name="phone" id="phone" placeholder="Enter Your Phone" value="{{$res->phone}}">
        <br>
        <br>
        Email: <input type="text" name="email" id="email" placeholder="Enter Your Email" value="{{$res->email}}">
        <br>
        <br>
        Password: <input type="password" name="password" id="password" placeholder="Enter Your Password" value="{{$res->password}}">
        <br>
        <button>Submit</button>
    </form>
</body>
</html>