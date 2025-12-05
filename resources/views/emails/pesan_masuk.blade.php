<!DOCTYPE html>
<html>
<head>
    <title>Pesan Baru</title>
</head>
<body>
    <h2>Halo, Syuja! Ada pesan baru nih.</h2>
    <p><strong>Dari:</strong> {{ $data['email'] }}</p>
    <p><strong>Isi Pesan:</strong></p>
    <blockquote style="background: #f9f9f9; padding: 10px; border-left: 5px solid #ccc;">
        {{ $data['pesan'] }}
    </blockquote>
    <p>Segera balas ya!</p>
</body>
</html>