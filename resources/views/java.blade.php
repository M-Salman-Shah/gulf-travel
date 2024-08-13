<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>javascript</h1>
    <p>we are learing javascript</p>
    <h2>partners</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>addres</th>
                <th>email</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($partners as $partner) {
                    ?>
                        <tr>
                            <td><?php echo $partner["id"] ; ?></td>
                            <td><?php echo $partner["name"] ; ?></td>
                            <td><?php echo $partner["address"] ; ?></td>
                            <td><?php echo $partner["email"] ; ?></td>
                        </tr>
                    <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>