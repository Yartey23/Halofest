<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Success | Halo Fest</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
        url('https://images.unsplash.com/photo-1541532713592-79a0317b6b77?ixlib=rb-4.1.0') center/cover;
      font-family: 'Montserrat', sans-serif;
      color: white;
      text-align: center;
    }

    .card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 40px 60px;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 25px rgba(255, 0, 110, 0.3);
      max-width: 500px;
      animation: fadeIn 1.5s ease;
    }

    .card h1 {
      font-family: 'Audiowide', cursive;
      font-size: 2.3em;
      margin-bottom: 15px;
      text-shadow: 0 0 10px #ff006e;
    }

    .card p {
      color: #ddd;
      font-size: 1.1em;
      margin-bottom: 25px;
    }

    .cta {
      display: inline-block;
      background: #ff006e;
      color: white;
      padding: 12px 28px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    .cta:hover {
      background: #e60063;
      box-shadow: 0 0 15px #ff006e;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>🎉 You're In, <?php echo htmlspecialchars($_GET['name']); ?>! 🎉</h1>
    <p>Thanks for signing up for <strong>Halo Fest</strong> — get ready for an unforgettable night of lights, music, and vibes!</p>
    <p>We'll be sending you an email with your ticket details soon. Keep an eye on your inbox!</p>
    <a href="index.php" class="cta">Back to Home</a>
  </div>
</body>
</html>
