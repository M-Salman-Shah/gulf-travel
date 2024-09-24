<?php

use App\Models\User;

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

$sql2 = "SELECT name, email FROM clients WHERE id > 2 ORDER BY created_at DESC;";
$variables = (object) $conn->query($sql);

var_dump($variables);
?>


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
        @foreach($invoices as $i)
            <tr>
                <td>{{ $i->travelAgency->name }}</td>
                <td>{{ $i->client->name }}</td>
                <td>{{$i->creator_name }} </td>
            </tr>
        @endforeach
        <tr>
            <td>Users</td>
        </tr>
        @foreach($users as $user)
            <tr>
                <td>{{ $user }}</td>
            </tr>
        @endforeach
        <tr>
            <td>Payments</td>
        </tr>
{{--    @foreach($payments as $payment)--}}
        <tr>
            <td>
                {{
                    $payments
                }}
            </td>
        </tr>
{{--    @endforeach--}}
        <tr>
            <td>Clients</td>
        </tr>
    @foreach($clients as $client)
        <tr>
            <td>{{$client->name}}</td>
            <td>{{$client->email}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
{{--@foreach($invoice as $in)--}}
{{--        {{ $in }}--}}
{{--@endforeach--}}

    </body>
</html>

<?php

?>
