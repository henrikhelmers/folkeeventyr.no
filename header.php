<?php
  $frontpage = false;
  if($subPage == 'Alle eventyr - Forsiden') $frontpage = true;
?>
<!doctype html>
<html>
<head>

  <meta charset="utf-8">
  <meta name="author" content="Henrik Helmers, www.helmersworks.com">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  
	<meta property="og:type" content="website">
	<meta property="og:image" content="http://folkeventyr.com<?php echo $_SERVER['REQUEST_URI'] ?>bilde.png">

  <title><?php if($subPage) {echo $subPage . " | ";} ?>Norske folkeeventyr for barn og voksne</title>
  
  <!--[if lte IE 8]>
  <meta name="X-UA-Compatible" content="IE=edge,chrome=1"/>
  <script>
    // Adding support for .indexOf() to IE8 and below.
    if(!Array.prototype.indexOf){Array.prototype.indexOf=function(a){var b=this.length>>>0;var c=Number(arguments[1])||0;c=c<0?Math.ceil(c):Math.floor(c);if(c<0)c+=b;for(;c<b;c++){if(c in this&&this[c]===a)return c}return-1}}
  </script>
  <style>
    /* Removing borders on images. */
    img {border: 0}
  </style>
  <![endif]-->
  
  <link rel="stylesheet" href="/style/style.css" />
  <link href='http://fonts.googleapis.com/css?family=Crimson+Text:400,700' rel='stylesheet'>
  <script src="/js/prefixfree.min.js"></script>


  <script>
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
  
  <div id="header">
    <div id="header_deco">
      <div id="header_deco_two">
        <div class="wrapper">
          <a href="/">
            <img id="logo" src="/style/logo.png" alt="Logo">
          </a>
          <?php if(!$frontpage) { ?>
          <div id="overlay">
            <div id="related">
              <span></span>
            </div>
            <div id="ribbon">
              <span>Flere eventyr</span>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>

  <div class="eventyr wrapper">
    <div class="eventyr_deco">
      <div class="eventyr_deco_two">
        <?php if(!$frontpage) { ?>
        <div class="eventyr_header">
          <img src="bilde.png" alt="Illustrasjonsfoto til eventyret.">
          <h1><?php echo $subPage; ?></h1>
          <div id="tags"></div>
        </div>
        <?php
        } else {
        ?>
          <img src="bilde.png" alt="Illustrasjonsfoto til eventyret.">
          <div id="index"></div>
        <?php          
        } 
        ?>
        
        <div class="audio">
          <!--<audio controls style="width: 100%">
            <source src="">
            <source src="">
            <source src="">
          </audio> -->
        </div>

      
        <div class="tekst">