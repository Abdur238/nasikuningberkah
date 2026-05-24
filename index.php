<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nasi Kuning Berkah</title>

  <!-- FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background:
        linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)),
        linear-gradient(135deg, #fff6bf, #fde68a);

      overflow-x: hidden;
      color: white;
    }

    /* HEADER */

    header {
      width: 100%;
      padding: 20px 8%;

      display: flex;
      justify-content: space-between;
      align-items: center;

      position: fixed;
      top: 0;
      left: 0;

      z-index: 1000;

      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(10px);

      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .logo {
      font-size: 35px;
      font-weight: 800;
      color: white;
      text-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    }

    /* NAVBAR */

    .navbar {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
    }

    .navbar a {
      text-decoration: none;
      color: white;
      font-weight: 600;

      padding: 12px 24px;

      border-radius: 50px;

      background: rgba(255, 255, 255, 0.12);

      backdrop-filter: blur(8px);

      transition: 0.35s;

      box-shadow:
        0 6px 15px rgba(0, 0, 0, 0.15),
        inset 0 2px 5px rgba(255, 255, 255, 0.25);
    }

    .navbar a:hover,
    .navbar a.active {
      background: white;
      color: #ca8a04;
      transform: translateY(-5px) scale(1.05);
    }

    /* HERO */

    .hero {
      min-height: 100vh;

      display: flex;
      justify-content: center;
      align-items: center;

      padding: 120px 8% 60px;

      position: relative;
      overflow: hidden;
    }

    /* BACKGROUND IMAGE */

    .bg-image {
      position: absolute;

      width: 750px;

      top: 55%;
      left: 50%;

      transform: translate(-50%, -50%);

      opacity: 0.23;

      z-index: 1;

      animation: float 4s ease-in-out infinite;

      filter:
        drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3)) brightness(1.1) contrast(1.1);
    }

    @keyframes float {

      0% {
        transform: translate(-50%, -50%) translateY(0px);
      }

      50% {
        transform: translate(-50%, -50%) translateY(-20px);
      }

      100% {
        transform: translate(-50%, -50%) translateY(0px);
      }

    }

    /* CONTENT */

    .hero-content {
      position: relative;
      z-index: 2;

      text-align: center;

      background: rgba(255, 255, 255, 0.08);

      backdrop-filter: blur(10px);

      padding: 60px;

      border-radius: 35px;

      box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .hero-content h1 {
      font-size: 120px;
      font-weight: 800;

      line-height: 1;

      margin-bottom: 15px;

      color: white;

      text-shadow:
        0 8px 20px rgba(0, 0, 0, 0.35);
    }

    .hero-content h2 {
      font-size: 55px;
      font-weight: 600;

      margin-bottom: 40px;

      color: #fff8dc;

      text-shadow:
        0 5px 12px rgba(0, 0, 0, 0.25);
    }

    .hero-content p {
      font-size: 20px;
      margin-bottom: 40px;
      color: #fff;
    }

    /* BUTTON */

    .btn {
      display: inline-block;

      text-decoration: none;

      background: linear-gradient(135deg, #facc15, #eab308);

      color: white;

      padding: 18px 45px;

      border-radius: 50px;

      font-size: 20px;
      font-weight: 700;

      transition: 0.35s;

      box-shadow:
        0 12px 25px rgba(0, 0, 0, 0.25),
        inset 0 3px 8px rgba(255, 255, 255, 0.3);
    }

    .btn:hover {
      transform: translateY(-6px) scale(1.07);
      box-shadow:
        0 18px 35px rgba(0, 0, 0, 0.3);
    }

    /* FOOTER */

    footer {
      text-align: center;

      padding: 20px;

      background: #facc15;

      font-weight: 600;
    }

    /* RESPONSIVE */

    @media(max-width:900px) {

      header {
        flex-direction: column;
        gap: 15px;
      }

      .hero-content {
        padding: 35px 20px;
      }

      .hero-content h1 {
        font-size: 65px;
      }

      .hero-content h2 {
        font-size: 30px;
      }

      .hero-content p {
        font-size: 17px;
      }

      .bg-image {
        width: 400px;
      }

      .btn {
        padding: 15px 30px;
        font-size: 17px;
      }

    }
  </style>

</head>

<body>

  <header>

    <div class="logo">🍛 Nasi Kuning Berkah</div>

    <nav class="navbar">

      <a class="active" href="index.php">🏠 Home</a>

      <a href="menu.php">🍽️ Menu</a>

      <a href="kontak.php">📞 Kontak</a>

    </nav>

  </header>

  <section class="hero">

    <img class="bg-image"
      src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop">

    <div class="hero-content">

      <h1>Selamat Datang</h1>

      <h2>Di Warung Nasi Kuning Berkah</h2>

      <p>Nikmati Nasi Kuning Gurih, Lezat, dan Murah Meriah Setiap Hari</p>

      <a class="btn" href="menu.php">Lihat Menu</a>

    </div>

  </section>

  <footer>

    © 2026 Nasi Kuning Berkah

  </footer>

</body>

</html>