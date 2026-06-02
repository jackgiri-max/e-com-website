<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table><tr>
<th>id</th>
<th>Name</th>
<th>Phone number</th>
<th>schoolname</th>
<th>Product type</th>
<th>Quantity</th>
<th>Additional Require</th>
<th>Edit/Delete</th>
</tr>
@forEach($data as $row)
<tr>
    <td>{{$row->id}}</td>
    <td>{{$row->name}}</td>
    <td>{{$row->phno}}</td>
    <td>{{$row->schoolname}}</td>
    <td>{{$row->pt}}</td>
    <td>{{$row->qr}}</td>
    <td>{{$row->require}}</td>
    <td><button><a href="/edit/{{$row->id}}">edit</a></button>
    <button><a href="/delete/{{$row->id}}">delete</a></button></td>
</tr>
@endforeach


    </table>
</body>
</html>
