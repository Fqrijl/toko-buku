<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Many to Many</title>
</head>
<body>
    @forelse($data as $row)
        {{ $row->name }}<br>
        @forelse($row->komunitas_user ?? [] as $rowKU)
          {{ $rowKU->nama }}<br>
         @empty
            tidak ada komunitas<br>
        @endforelse
    @empty
        tidak ada data<br>
    @endforelse
</body>
</html>