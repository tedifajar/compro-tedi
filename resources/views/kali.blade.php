<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Form</title>
</head>
<body>
    <h2>Matematika Sederhana - Kali</h2>
    <form action="{{ route('kali-action') }}" method="post">
        @csrf
        <label for="">Angka 1</label>
        <input type="text" placeholder="Masukkan Angka" name="angka7" required>
        <br><br>
        <label for="">Angka 2</label>
        <input type="text" placeholder="Masukkan Angka" name="angka8" required>
        <br><br>
        <button>Kalikan</button>
    </form>

    <h3>Hasilnya adalah : {{ $hasilKali ?? 0 }} </h3>
</body>
</html>