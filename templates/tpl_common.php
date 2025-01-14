<?php

include_once(dirname(__DIR__) . '/includes/session.php');
include_once(dirname(__DIR__) . '/database/db_user.php');

if (isset($_SESSION['email'])) {
  $profile = getUserInfo($_SESSION['email'])['name'];
  $notifications = countNotifications($_SESSION['email']);
}

if (isset($_SESSION['messages'])) {
  $last_message = end($_SESSION['messages']);
  $_SESSION['messages'] = array();
}

function draw_header($page_name, $css_links = NULL, $js_links = NULL)
{
  global $profile, $last_message, $notifications;
 ?>
  <!DOCTYPE html>
  <html>

  <head>
    <title>Adopt A Pet</title>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/buddy/css/main.css">
    <link rel="stylesheet" href="/buddy/css/bar.css">
    <style>
        <style>
    .site-bar{
      margin-top:-43px;
    
      background:linear-gradient(40deg,white,#53BCF9,#1042F0);
    }
    footer h1{
      background-color:yellow;
      color:red;
    }
   
    a{
      padding:10px;
      border-radius:15px;
      text-decoration:none;
    }
  .site-bar  li a:hover{
      background-color:#167495;
      color:white;
      text-decoration:none;
      
    }
    footer{
      background-color:#f7ebd3;
    }

    header{
      background:url("/buddy/images/header.avif");
    }
   

  </style>
    </style>
    <?php
    foreach ((array)$css_links as $css) {
      echo '<link rel="stylesheet" href="/buddy/css/' . $css . '">';
    }
    ?>
    <script src="/buddy/js/main.js" defer></script>
    <?php
    foreach ((array)$js_links as $js) {
      echo '<script src="/buddy/js/' . $js . '" defer></script>';
    }
    ?>
  </head>

  <body>
    <?php if ($last_message != NULL) {
      if ($last_message['type'] == 'success') {
    ?>
        <div id="snackbar" class="success"><?= $last_message['content'] ?></div>
      <?php } else { ?>
        <div id="snackbar" class="error"><?= $last_message['content'] ?></div>
    <?php }
    } ?>

    <div id="popup" class="overlay">
      <div class="popup">
        <h2>Notifications</h2>
        <a class="close">&times;</a>
        <div class="content" id="popup-content">
          Nothing here...
        </div>
      </div>
    </div>

    <header class="site-bar">
      <a href="/buddy" class="logo"><img src="/buddy/css/images/dog.svg" /></a>
      <ul class="upper-ul">
        <?php if ($profile != NULL) { ?>
          <li>
            <a href="/buddy/pages/profile.php"><?= $profile ?></a>
          </li>
          <li>
            <a href="/buddy/actions/user/action_logout.php">Logout</a>
          </li>
        <?php } else { ?>
          <li>
            <a href="/buddy/pages/login.php">Login</a>
          </li>
          <li>
            <a href="/buddy/pages/register.php">SignUp</a>
          </li>
        <?php } ?>
      </ul>
      <ul class="lower-ul">
        <li>
          <a href="/buddy/index.php">
            Home
          </a>
        </li>
        <li>
          <a href="/buddy/pages/adopt-list.php">
            Adopt
          </a>
        </li>
        <li>
          <a href="/buddy/pages/new-pet.php">
            Send for Adoption
          </a>
        </li>
        <li>
          <a href="/buddy/pages/contacts.php">
            Contact Us
          </a>
        </li>
      </ul>
      <i class="fas fa-bell fa-2x" <?php if($notifications > 0){ echo 'data-count="'. $notifications .'"'; } ?>id="notification"></i>
      <hr>
    </header>
    <?php
    if ($page_name) {
    ?>
      <section class="top-banner">
        <img src="/buddy/css/images/banner.png" />
        <h2>
          <?= $page_name ?>
        </h2>
      </section>
  <?php }
  } ?>

<?php
function draw_footer()
{
    echo '<footer class="h1">';
    
    // Main footer content
    echo '<p>&copy; ' . date('Y') . '<a href="/buddy/"> <b> Petspot</b></a> . All Rights Reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>';
    
    // Additional content
    echo '<div>';
    
    // Contact information
    echo '<p>Contact us: <a href="mailto:info@petspot.com">info@petspot.com</a></p>';
    
    // Social media links
    echo '<p>Follow us on social media: <a href="#" target="_blank">Facebook</a> | <a href="#" target="_blank">Twitter</a> | <a href="#" target="_blank">Instagram</a></p>';
    
    // Navigation menu
    echo '<nav>';
    echo '';
    echo '<li><a href="/buddy">Home</a></li>';
    echo '<li><a href="/buddy/pages/adopt-list.php">Adopt</a></li>';
    echo '<li><a href="/buddy/pages/new-pet.php">Send For Adoption</a></li>';
    echo '<li><a href="/buddy/pages/contacts.php">Contact Us</a></li>';
    echo '';  
    echo '</nav>';
    
    // Copyright information
  
    
    echo '</div>';

    // Closing footer tag
    echo '</footer>';
}
?>



   <div>
    <center> 
     <a href="/buddy" ><h1>𝓟𝓮𝓽𝓢𝓹𝓸𝓽</h1></a>
</div>
  </body> 

  </html>
<?php  ?>