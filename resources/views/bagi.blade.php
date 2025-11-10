<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Form</title>
</head>
<body>
    <h3>Matematika Sederhana - Bagi</h3>
    <form action="{{ route('bagi-action') }}" method="post">
        @csrf
        <label for="">Angka 1</label>
        <input type="text" placeholder="Masukkan Angka" name="angka5" required>
        <br><br>
        <label for="">Angka 2</label>
        <input type="text" placeholder="Masukkan Angka" name="angka6" required>
        <br><br>
        <button>Bagi</button>
    </form>

    <h4>Hasilnya adalah : {{ $hasilBagi ?? 0 }}</h4>
</body>
</html>