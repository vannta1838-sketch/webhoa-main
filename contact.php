<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Liên hệ - Daisy Flower</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .contact-image iframe {
      width: 100%;
      height: 100%;
      min-height: 350px;
      border-radius: 10px;
      display: block;
    }
  </style>
</head>
<body>

<?php include("header.php"); ?>

<!-- PHẦN LIÊN HỆ + GOOGLE MAPS -->
<section class="contact-section">
  <h2 class="contact-title"><span>Liên Hệ</span></h2>
  <div class="contact-content">
    
    <div class="contact-form">
      <form action="#" method="post">
        <input type="text" name="name" placeholder="Họ và tên" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="text" name="number" placeholder="Số điện thoại" required />
        <textarea name="message" placeholder="Nội dung liên hệ" rows="5" required></textarea>
        <button type="submit">Gửi Liên Hệ</button>
      </form>
    </div>

    <div class="contact-image">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1926.975989189064!2d106.6828395591743!3d10.828063950914403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528f96360ed9d%3A0xf51b8263a7cf4f92!2zMjAgxJAuIFBoYW4gVsSDbiBUcuG7iywgUGjGsOG7nW5nIDEsIEjhuqFuaCBUaMO0bmcsIEjhu5MgQ2jDrSBNaW5oLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1775742736362!5m2!1svi!2s" 
        width="600" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

  </div>
</section>

<?php include("footer.php"); ?>

</body>
</html>