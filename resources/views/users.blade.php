<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Password</th>
            </tr>
            <tbody>
                @foreach($res as $ress)
                <tr>
                    <td>{{$ress->id}}</td>
                    <td>{{$ress->name}}</td>
                    <td>{{$ress->age}}</td>
                    <td>{{$ress->place}}</td>
                    <td>{{$ress->phone}}</td>
                    <td>{{$ress->email}}</td>
                    <td>{{$ress->password}}</td>
                    <td><a href="{{url('edit/'.$ress->id)}}">Edit</a></td>
                    <td><a href="{{ url('dele/' . $ress->id) }}">Delete</a></td>
                </tr>
                @endforeach
            </tbody>
        </thead>
    </table>
</body>
</html>