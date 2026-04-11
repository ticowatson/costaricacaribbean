<style>
    
    /* ===== DARK FOOTER STYLE ===== */
.footer {
  background: #000; /* deep black */
  border-top: 3px solid #00d68f; /* tropical green accent */
  padding: 50px 20px 25px;
  text-align: center;
  color: #f5f5f5;
  font-family: 'Poppins', sans-serif;
}

.footer-content {
  max-width: 1100px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 28px;
  align-items: center;
}

/* Text section */
.footer-section h4 {
  font-size: 1.5rem;
  margin-bottom: 10px;
  color: #00ffb3; /* neon greenish tone */
  letter-spacing: 1px;
}

.footer-section p,
.footer-section a {
  color: #ddd;
  text-decoration: none;
  font-size: 0.95rem;
}

.footer-section a:hover {
  color: #00d68f;
}

/* Social icons */
.social {
  display: flex;
  gap: 22px;
  justify-content: center;
}

.social-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 2px solid #fff;
  color: #fff;
  font-size: 1.4rem;
  transition: all 0.3s ease;
}

.social-icon:hover {
  background: #00d68f;
  color: #000;
  transform: scale(1.15);
  box-shadow: 0 0 12px #00d68f;
}

/* Brand highlights */
.fb:hover { background: #1877F2; color: #fff; box-shadow: 0 0 12px #1877F2; }
.ig:hover { background: #E4405F; color: #fff; box-shadow: 0 0 12px #E4405F; }
.wa:hover { background: #25D366; color: #fff; box-shadow: 0 0 12px #25D366; }

/* Legal info */
.legal {
  font-size: 0.9rem;
  color: #aaa;
}

.legal a {
  color: #00d68f;
  text-decoration: none;
}

.legal a:hover {
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
  .social-icon {
    width: 40px;
    height: 40px;
    font-size: 1.2rem;
  }
}

/* ===== FLOATING WHATSAPP BUTTON ===== */
.whatsapp-float {
  position: fixed;
  bottom: 25px;
  right: 25px;
  background-color: #25D366;
  color: #fff;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  text-align: center;
  font-size: 2rem;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
  z-index: 1000;
  transition: all 0.3s ease;
}

.whatsapp-float:hover {
  transform: scale(1.15);
  background-color: #1ebe5d;
  box-shadow: 0 0 15px #25D366;
}

.whatsapp-float i {
  line-height: 60px;
}

    </style>
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <a href="index.php">
        <h4>Costa Rica Caribbean</h4>
      </a>
      <p>
        Manzanillo, Limón, Costa Rica<br />
        WhatsApp:
        <a href="https://wa.me/50688902444" target="_blank">+506 88902444</a><br />
        
        <!-- General contact -->
        <strong>General / General:</strong>
        <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a><br />

        <!-- Business & partners -->
        <strong>Business & Partners / Socios:</strong>
        <a href="mailto:partners@costaricacaribbean.com">partners@costaricacaribbean.com</a><br />

        <!-- Investors -->
        <strong>Investors / Inversionistas:</strong>
        <a href="mailto:investors@costaricacaribbean.com">investors@costaricacaribbean.com</a>
      </p>
    </div>

<div class="footer-section social">
      <a
        href="https://www.facebook.com/costaricacaribbean"
        target="_blank"
        class="social-icon fb"
      >
        <i class="fa-brands fa-facebook"></i>
      </a>
      <a
        href="https://www.instagram.com/costaricacaribbean"
        target="_blank"
        class="social-icon ig"
      >
        <i class="fa-brands fa-instagram"></i>
      </a>
      <a
        href="https://wa.me/50688902444"
        target="_blank"
        class="social-icon wa"
      >
 <i class="fa-brands fa-whatsapp"></i>

      </a>
    </div>

    <div class="footer-section legal">
      <p>© 2025 Costa Rica Caribbean. All Rights Reserved.</p>

      <p>
        <a href="/unete-en.php">Join Us</a> / <a href="/unete.php">Únete</a><br>
        <a href="/investors-en.php">Looking to Invest?</a> /
        <a href="/investors.php">Buscamos inversionistas</a><br>
        <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
      </p>
    </div>

    <br /><br />
  </div>
</footer>

