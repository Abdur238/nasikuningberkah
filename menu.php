<?php
$menu = [
  [
    "nama" => "Nasi Kuning Ayam + Tempe + Mie",
    "harga" => "Rp5.000",
    "gambar" => "https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "nama" => "Nasi Kuning + Telur Setengah",
    "harga" => "Rp7.000",
    "gambar" => "https://images.unsplash.com/photo-1559847844-5315695dadae?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "nama" => "Nasi Kuning Special",
    "harga" => "Rp10.000",
    "gambar" => "https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "nama" => "Nasi Kuning Komplit",
    "harga" => "Rp12.000",
    "gambar" => "https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop"
  ]
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu - Nasi Kuning Berkah</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #fff8e1, #f59e0b, #92400e);
      overflow-x: hidden;
    }

    header {
      background: rgba(146, 64, 14, 0.92);
      color: white;
      text-align: center;
      padding: 20px;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
    }

    header h1 {
      font-size: 40px;
      text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.3);
    }

    .navbar {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 15px;
      flex-wrap: wrap;
    }

    .navbar a {
      text-decoration: none;
      color: white;
      font-weight: bold;
      font-size: 18px;
      padding: 12px 28px;
      border-radius: 50px;
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.25);
      transition: 0.3s;
    }

    .navbar a:hover,
    .navbar a.active {
      background: #fff8e1;
      color: #92400e;
      transform: translateY(-5px);
    }

    .menu {
      padding: 60px 20px;
      text-align: center;
    }

    .menu h2 {
      font-size: 65px;
      color: #78350f;
      margin-bottom: 45px;
      text-shadow:
        4px 4px 0 #fff8e1,
        8px 8px 18px rgba(0, 0, 0, 0.25);
    }

    .container {
      display: flex;
      justify-content: center;
      gap: 35px;
      flex-wrap: wrap;
    }

    .card {
      width: 320px;
      background: rgba(255, 248, 225, 0.92);
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 18px 35px rgba(0, 0, 0, 0.3);
      transition: 0.3s;
      backdrop-filter: blur(8px);
    }

    .card:hover {
      transform: translateY(-12px) scale(1.03);
    }

    .card img {
      width: 100%;
      height: 230px;
      object-fit: cover;
    }

    .card-content {
      padding: 25px;
    }

    .card-content h3 {
      color: #78350f;
      font-size: 21px;
      margin-bottom: 12px;
    }

    .harga {
      color: #d97706;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .jumlah-label {
      display: block;
      color: #78350f;
      font-weight: bold;
      margin-bottom: 8px;
    }

    .jumlah {
      width: 90px;
      padding: 10px;
      border-radius: 15px;
      border: 2px solid #d97706;
      margin-bottom: 18px;
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      background: #fff8e1;
      color: #78350f;
      outline: none;
    }

    .btn {
      display: inline-block;
      background: linear-gradient(135deg, #f59e0b, #b45309);
      color: white;
      padding: 14px 32px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: bold;
      border: none;
      cursor: pointer;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
      transition: 0.3s;
      font-size: 16px;
    }

    .btn:hover {
      transform: scale(1.08);
      background: linear-gradient(135deg, #d97706, #78350f);
    }

    @media(max-width:600px) {
      header h1 {
        font-size: 26px;
      }

      .navbar a {
        font-size: 14px;
        padding: 9px 14px;
      }

      .menu h2 {
        font-size: 42px;
      }

      .card {
        width: 92%;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>🍛 Menu Nasi Kuning</h1>

    <nav class="navbar">
      <a href="index.php">🏠 Home</a>
      <a class="active" href="menu.php">🍽️ Menu</a>
      <a href="kontak.php">📞 Kontak</a>
    </nav>
  </header>

  <section class="menu">
    <h2>Menu Favorit</h2>

    <div class="container">

      <?php foreach ($menu as $index => $item) { ?>

        <div class="card">
          <img src="<?php echo $item['gambar']; ?>">

          <div class="card-content">
            <h3><?php echo $item['nama']; ?></h3>

            <p class="harga"><?php echo $item['harga']; ?></p>

            <label class="jumlah-label">Jumlah Pesanan</label>

            <input
              type="number"
              class="jumlah"
              id="jumlah<?php echo $index; ?>"
              value="1"
              min="1">

            <br>

            <button
              class="btn"
              onclick="pesanWA(
              '<?php echo $item['nama']; ?>',
              '<?php echo $item['harga']; ?>',
              document.getElementById('jumlah<?php echo $index; ?>').value
            )">
              Beli Sekarang
            </button>
          </div>
        </div>

      <?php } ?>

    </div>
  </section>

  <script>
    function pesanWA(nama, harga, jumlah) {
      let pesan =
        "Halo, saya mau pesan:%0A%0A" +
        "Menu: " + nama + "%0A" +
        "Harga: " + harga + "%0A" +
        "Jumlah: " + jumlah + "%0A%0A" +
        "Dari website Nasi Kuning Berkah";

      let nomorWA = "6285182419395";

      let url = "https://wa.me/" + nomorWA + "?text=" + pesan;

      window.open(url, "_blank");
    }
  </script>

</body>

</html>