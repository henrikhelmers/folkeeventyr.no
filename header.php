<!doctype html>
<html>
<head>

  <meta charset="utf-8">
  <meta name="author" content="Henrik Helmers, www.helmersworks.com">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  
	<meta property="og:type" content="website">
	<meta property="og:image" content="http://folkeventyr.com<?php echo $_SERVER['REQUEST_URI'] ?>bilde.png">

  <title><?php if($subPage) {echo $subPage . " | ";} ?>folkeventyr.com</title>
  
  <link rel="stylesheet" href="/style/style.css" />
  <link href='http://fonts.googleapis.com/css?family=Crimson+Text:400,600' rel='stylesheet' type='text/css'>
  <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">

  <script defer src="http://code.jquery.com/jquery.min.js"></script>
  <script defer type="text/javascript">
  
    var _gaq = _gaq || [];
    _gaq.push(['_setAccount', 'UA-XXXXXXX-X']);
    _gaq.push(['_trackPageview']);
  
    (function() {
      var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
      ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
      var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
    })();
  
  </script>
</head>

<body>

  <div id="fb-root"></div>
  <script>(function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "//connect.facebook.net/nb_NO/all.js#xfbml=1&appId=XXXXXXXXXXXXXXX";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));</script>
  
  <div class="header">
    <div class="logo">
      <a href="/">
        <img src="/style/logo.png">
      </a>
      <div class="eventyrliste_toggle" onclick="$('.el_liste').toggleClass('aktiv');$(this).toggleClass('aktiv');"></div>
    </div>
  </div>

  <div id="eventyrliste">
    <?php include('meny.php'); ?>
  </div>
  
  <div class="eventyr">
    <div class="eventyr_deco">
      <div class="eventyr_deco_two">
        <div class="eventyr_header">
          <img src="bilde.png" alt="Illustrasjonsfoto til eventyret.">
          <h1><?php if($subPage) {echo $subPage;} ?></h1>
        </div>
        <div class="audio">
          <!--<audio controls style="width: 100%">
            <source src="">
            <source src="">
            <source src="">
          </audio> -->
        </div>

      
        <div class="tekst">
          <div class="fb-like" data-layout="box_count" data-send="true"></div>