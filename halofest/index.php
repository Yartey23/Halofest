<?php include("db_connect.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halo Fest - The Ultimate House Party</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <div class="logo">HALO FEST</div>
    <nav>
      <a href="#about">About</a>
      <a href="#tickets">Tickets</a>
      <a href="#signup">Join</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <section class="hero">
    <div class="overlay"></div>
    <div class="hero-text">
      <h1 class="glow">HALO FEST 2025</h1>
      <p>The ultimate night of music, lights, and good vibes.</p>
      <a href="#signup" class="cta">Get Your Ticket 🎟️</a>
      <div id="countdown"></div>
    </div>
  </section>

  <section id="about" class="about">
  <h2>About Halo Fest</h2>
  <p>Get ready for a night that redefines vibes — Halo Fest 2025 brings together the city's hottest DJs, creative souls, and energy you won't find anywhere else.</p>
  
  <div class="activities">
    <h3>🔥OUTLINE </h3>
    <ul>
      <li>🎧 Live DJ sets & surprise guest performances</li>
      <li>🍹 Custom cocktail and mocktail bar</li>
      <li>💃 Dance battles and vibe challenges</li>
      <li>📸 Photo booth & creative corner</li>
      <li>🌈 Glow-in-the-dark face painting</li>
      <li>🎁 Raffle giveaways and VIP experience prizes</li>
      <li>🕶️ Secret after-hours chill zone</li>
    </ul>
  </div>
</section>

  <section id="tickets" class="section">
    <h2>Tickets</h2>
    <div class="ticket-options">
      <div class="ticket-card">
        <h3>Regular</h3>
        <p>$10</p>
      </div>
      <div class="ticket-card">
        <h3>VIP</h3>
        <p>$20</p>
      </div>
      <div class="ticket-card">
        <h3>VVIP</h3>
        <p>$30</p>
      </div>
    </div>
  </section>

  <section id="signup" class="section signup">
    <h2>Sign Up & Get Your Ticket</h2>
    <form action="process.php" method="POST" onsubmit="return validateForm()">
      <input type="text" name="name" placeholder="Your Name">
      <input type="email" name="email" placeholder="Your Email">
      <select name="ticket_type">
        <option value="">Select Ticket Type</option>
        <option value="Regular">Regular</option>
        <option value="VIP">VIP</option>
        <option value="VVIP">VVIP</option>
      </select>
      <button type="submit">Join the Party</button>
    </form>
  </section>

  <footer id="contact">
    <p>Follow us @halofest</p>
    <div class="socials">
      <a href="#">Instagram</a> |
      <a href="#">TikTok</a> |
      <a href="#">X (Twitter)</a>
    </div>
    <p>© 2025 Halo Fest. All rights reserved.</p>
  </footer>

  <script>
  // Countdown Timer
  const eventDate = new Date("Dec 20, 2025 20:00:00").getTime();
  const countdown = document.getElementById("countdown");
  setInterval(() => {
    const now = new Date().getTime();
    const diff = eventDate - now;
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const mins = Math.floor((diff / (1000 * 60)) % 60);
    countdown.innerHTML = `${days}d ${hours}h ${mins}m`;
  }, 1000);

  // Form validation
  function validateForm() {
    const name = document.forms[0]["name"].value.trim();
    const email = document.forms[0]["email"].value.trim();
    const ticket = document.forms[0]["ticket_type"].value;
    if (!name || !email || !ticket) {
      alert("Please fill in all fields!");
      return false;
    }
    return true;
  }
  </script>
</body>
</html>
