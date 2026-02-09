<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Főoldal</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    />
  </head>
  <body>
    <div class="nav-overlay" id="navOverlay" onclick="closeNav()"></div>
    <button class="hamburger" onclick="toggleNav()">☰</button>
    <header
      class="header"
      style="
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
      "
    >
      Főoldal
      <div class="datum"><?php echo date("Y. m. d. - H:i"); ?></div>
    </header>

    <div class="also">
      <nav class="nav" id="nav">
        <a href="index.php" onclick="closeNav()">Főoldal</a>
        <a href="rolam.html" onclick="closeNav()">Rólam</a>
        <a href="about.html" onclick="closeNav()">Tanulmányok</a>
        <a href="skills.html" onclick="closeNav()">Készségek</a>
        <a href="hobbik.html" onclick="closeNav()">Hobbik</a>
        <a href="oldalak.html" onclick="closeNav()">Kedvenc oldalak</a>
        <a href="Contact.html" onclick="closeNav()">Elérhetőség</a>
      </nav>

      <div class="jobb">
        <div class="kepszoveg">
          <div class="kep1cont animate__animated animate__fadeIn">
            <img src="images/kep1.jpg" alt="Kép 1" />
          </div>

          <div class="flexszoveg">
            <p class="szoveg1">Üdvözöllek az oldalamon!</p>
            <p class="szoveg2">A nevem:</p>
            <p class="nev">Berényi Ákos</p>
          </div>
        </div>
        <div class="nagyszoveg">
          <p>
            Ez egy egyszerű bemutatkozó oldal, ahol megosztom a tantárgyből
            szerzett tapasztalatimat, jövőbeli terveimet és egyéb információkat
            rólam.
          </p>
        </div>
      </div>
    </div>

    <script>
      function toggleNav() {
        const nav = document.getElementById("nav");
        const overlay = document.getElementById("navOverlay");
        nav.classList.toggle("active");
        overlay.classList.toggle("active");
      }

      function closeNav() {
        const nav = document.getElementById("nav");
        const overlay = document.getElementById("navOverlay");
        nav.classList.remove("active");
        overlay.classList.remove("active");
      }

      // Kattintás a navigáción kívülre bezárja a menüt
      document.addEventListener("click", function (event) {
        const nav = document.getElementById("nav");
        const hamburger = document.querySelector(".hamburger");
        const overlay = document.getElementById("navOverlay");

        if (!nav.contains(event.target) && !hamburger.contains(event.target)) {
          nav.classList.remove("active");
          overlay.classList.remove("active");
        }
      });
    </script>
  </body>
</html>
