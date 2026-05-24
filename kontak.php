<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - Nasi Kuning Berkah</title>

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

    .kontak {
      min-height: 80vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 50px 20px;
    }

    .box {
      width: 500px;
      max-width: 100%;
      background: rgba(255, 248, 225, 0.92);
      padding: 45px;
      border-radius: 35px;
      text-align: center;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(8px);
      transition: 0.3s;
    }

    .box:hover {
      transform: translateY(-10px);
    }

    .box h2 {
      color: #78350f;
      font-size: 48px;
      margin-bottom: 25px;
      text-shadow: 3px 3px 0 white;
    }

    .box p {
      font-size: 20px;
      margin: 16px 0;
      color: #3f2a14;
      font-weight: 500;
    }

    .wa {
      display: inline-block;
      margin-top: 28px;
      background: #25D366;
      color: white;
      padding: 15px 35px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
      transition: 0.3s;
    }

    .wa:hover {
      transform: scale(1.08);
    }

    @media(max-width:600px) {
      header h1 {
        font-size: 26px;
      }

      .navbar a {
        font-size: 14px;
        padding: 9px 14px;
      }

      .box {
        padding: 30px 20px;
      }

      .box h2 {
        font-size: 36px;
      }

      .box p {
        font-size: 16px;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>📞 Kontak Kami</h1>

    <nav class="navbar">
      <a href="index.php">🏠 Home</a>
      <a href="menu.php">🍽️ Menu</a>
      <a class="active" href="kontak.php">📞 Kontak</a>
    </nav>
  </header>

  <section class="kontak">
    <div class="box">
      <h2>Nasi Kuning Berkah</h2>

      <p>📍 Jl. Tien Soeharto Tabang Baru No.128</p>
      <p>📞 085182419395</p>
      <p>📞 085145972969</p>
      <p>📧 nasikuning@email.com</p>

      <a class="wa"
        href="https://wa.me/6285182419395?text=Halo,%20saya%20mau%20bertanya%20tentang%20Nasi%20Kuning%20Berkah"
        target="_blank">
        Chat WhatsApp
      </a>
    </div>
  </section>

</body>

</html>