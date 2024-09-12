<?php
    $SERVERNAME = "localhost";
    $USERNAME = "root";
    $PASSWORD = "";
    $DATABASE = "visa_portal";

$conn = new mysqli($SERVERNAME, $USERNAME, $PASSWORD, $DATABASE);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM `invoices` INNER JOIN travel_agencies ON invoices.travel_agency_id=travel_agencies.id ";
$variable = $conn->query($sql);
var_dump($variable);
?>
{{--SELECT Orders.OrderID, Customers.CustomerName, Orders.OrderDate--}}
{{--FROM Orders--}}
{{--INNER JOIN Customers ON Orders.CustomerID=Customers.CustomerID;--}}


    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<table>
    <thead>
        <tr>
            <td>travel Agency</td>
            <td>Client</td>
            <td>created_by</td>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice as $i)
            <tr>
                <td>{{ $i->travelAgency->name }}</td>
                <td>{{ $i->client->name }}</td>
                <td>{{ $i->user }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@foreach($invoice as $in)
        {{ $in }}
@endforeach


    </body>
</html>

