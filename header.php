<!doctype html>
<html>
<head>

  <meta charset="utf-8">
  <meta name="author" content="Henrik Helmers, www.helmersworks.com">
  <title>folkeventyr.com<?php if($subPage) {echo " | " . $subPage;} ?></title>
  
  <link rel="stylesheet" href="/style/style.css" />
  <link href='http://fonts.googleapis.com/css?family=Crimson+Text:400,600' rel='stylesheet' type='text/css'>

  <script defer src="http://code.jquery.com/jquery.min.js"></script>
</head>

<body>
  <?php include("analytics.php"); ?>
  
  <div class="header">
    <div class="logo">
      <img src="/style/logo.png">
      <div class="eventyrliste_toggle" onclick="$('#el_liste').toggleClass('aktiv');$(this).toggleClass('aktiv');"></div>
    </div>
  
    <div id="eventyrliste">
    <?php include('../meny.php'); ?>
    </div>
  </div>

  <div class="eventyr">
    <!-- <img src="bilde.png" alt="Illustrasjonsfoto til eventyret.">-->
    <style>html{background-image: url(bilde.png);}</style>
    <h1><?php if($subPage) {echo $subPage;} ?></h1>
  
    <div class="audio">
      <!--<audio controls style="width: 100%">
        <source src="">
        <source src="">
        <source src="">
      </audio> -->
    </div>

    <div class="tekst">