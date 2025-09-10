<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <ul>
        @foreach($data as $mhs)
            <li>{{ $mhs->nama }} - {{ $mhs->npm }} - {{ $mhs->prodi }}</li>
        @endforeach
    </ul>
</body>
</html>