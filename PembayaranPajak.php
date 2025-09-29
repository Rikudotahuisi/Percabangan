<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hitung Pembayaran Pajak</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    label { display: block; margin-top: 8px; }
    input, select { padding: 6px; margin-top: 4px; }
    button { margin-top: 12px; padding: 6px 12px; }
    .result { margin-top: 20px; }
    .bold { font-weight: bold; }
  </style>
</head>
<body>
  <h2>Program Hitung Pembayaran Pajak</h2>

  <form method="post">
    <label>Nilai Pajak:
      <input type="number" name="nilai" required>
    </label>

    <label>Tahun Lalu Tepat Waktu?
      <select name="tahun_lalu">
        <option value="Ya">Ya</option>
        <option value="Tidak">Tidak</option>
      </select>
    </label>

    <label>Tahun Ini Tepat Waktu?
      <select name="tahun_ini">
        <option value="Ya">Ya</option>
        <option value="Tidak">Tidak</option>
      </select>
    </label>

    <button type="submit">Hitung</button>
  </form>

  <div class="result">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nilai = $_POST["nilai"];
        $tahun_lalu = $_POST["tahun_lalu"];
        $tahun_ini = $_POST["tahun_ini"];

        $total = $nilai;

        // Aturan: jika tahun lalu terlambat dan tahun ini terlambat
        if ($tahun_lalu == "Tidak" && $tahun_ini == "Tidak") {
            $potongan = (0.10 * $nilai) + 30000;
            $total = $nilai - $potongan;
            echo "<p><b>Keterangan:</b> Mendapat keringanan 10% + Rp 30.000</p>";
        } else {
            echo "<p><b>Keterangan:</b> Tidak mendapat keringanan</p>";
        }

        echo "<p>Nilai Pajak: Rp " . number_format($nilai, 0, ',', '.') . "</p>";
        echo "<p class='bold'>Total yang harus dibayar: Rp " . number_format($total, 0, ',', '.') . "</p>";
    }
    ?>
  </div>
</body>
</html>
