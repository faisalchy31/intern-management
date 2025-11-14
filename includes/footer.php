<?php
// includes/footer.php
?>
<style>
  .footer-glass {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-top: 1px solid rgba(255, 255, 255, 0.25);
    text-align: center;
    color: #fff;
    padding: 1.2rem 0;
    font-family: "Poppins", sans-serif;
    position: relative;
    overflow: hidden;
    animation: fadeInFooter 1.2s ease-in-out;
  }

  @keyframes fadeInFooter {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .footer-glass::before {
    content: "";
    position: absolute;
    top: 0;
    left: -50%;
    width: 200%;
    height: 100%;
    background: linear-gradient(90deg, rgba(255,255,255,0.05), rgba(255,255,255,0.15), rgba(255,255,255,0.05));
    animation: shimmer 6s infinite linear;
  }

  @keyframes shimmer {
    0% {transform: translateX(-50%);}
    100% {transform: translateX(50%);}
  }

  .footer-glass p {
    margin: 0;
    font-size: 0.95rem;
    letter-spacing: 0.4px;
    z-index: 2;
    position: relative;
  }

  .footer-glass p:hover {
    color: #ffde59;
    transition: color 0.3s ease;
  }

  .footer-glass .container {
    z-index: 2;
    position: relative;
  }

  body {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
  }
</style>

</main>
<footer class="footer-glass">
  <div class="container">
    <p>© <?php echo date('Y'); ?> Intern Portal — Built with ❤️</p>
  </div>
</footer>
<script src="/intern_portal/js/main.js"></script>
</body>
</html>
