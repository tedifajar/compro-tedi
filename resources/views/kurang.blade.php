<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurang-kurangan</title>
</head>
<body>
    <h2>Matematika Sederhana - Kurang</h2>
    <form action="{{ route('kurang-action') }}" method="post">
        @csrf
        <label for="">Angka 1</label>
        <input type="text" placeholder="Masukkan Angka" name="angka3" required>
        <br><br>
        <label for="">Angka 2</label>
        <input type="text" placeholder="Masukkan Angka" name="angka4" required>
        <br><br>
        <button>Kurangkan</button>
    </form>

    <h3>Hasilnya adalah : {{ $hasilKurang ?? 0 }} </h3>
</body>
</html>