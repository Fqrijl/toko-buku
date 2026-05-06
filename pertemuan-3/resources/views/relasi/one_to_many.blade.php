<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One to many</title>
</head>
<body>
    @foreach ($data as $row)
        <h3>{{ $row->name }}</h3>
        <br>
        @foreach ($row->pesanan as $rowPesanan)
            <li>{{ $rowPesanan->id }} - {{ $rowPesanan->created_at }}</li>
        @endforeach
    @endforeach
        </ul>
</body>
</html>