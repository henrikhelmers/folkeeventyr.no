<?php
  setlocale(LC_ALL, 'no_NO.UTF-8');
  header ('Content-type: text/html; charset=utf-8');

  $frontpage = false;
  $fourofour = false;
  $output = "";
  if($subPage == "Alle eventyr") $frontpage = true;
  if($subPage == "Eventyr ikke funnet") $fourofour = true;

  /* READ STORIES FROM JSON */
  $stories = json_decode(file_get_contents(realpath($_SERVER["DOCUMENT_ROOT"] . "/stories.json")),true);
  $tags = array();
  $currentStory;
  $currentTags = array();

  /* FIND UNIQUE TAGS */
  foreach($stories as $story) {
    foreach($story["tags"] as $tag) {
      array_push($tags, $tag);
    }
    // SET CURRENT STORY
    if($story["title"] == $subPage) {
      $currentStory = $story;
    }
  }

  /* SORT TAGS BY FREQUENCY, REMOVE DUPLICATES */
  $tags = array_count_values($tags);
  arsort($tags);

?>

<!doctype html>
<html lang="no">
<head>

  <meta charset="utf-8">
  <meta name="author" content="Henrik Helmers, www.henrikhelmers.no">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

  <meta property="og:type" content="website">
  <meta property="og:image" content="http://folkeeventyr.no<?php echo $_SERVER['REQUEST_URI'] ?>bilde.png">

  <title><?php if($subPage) {echo $subPage . " | ";} ?>Norske folkeeventyr for barn og voksne</title>

  <!--[if lte IE 8]>
    <script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
  <![endif]-->
  <style><?php include("style/style.css") ?></style>

  <script type="text/javascript">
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
    <div class="wrapper">
      <a href="/">
        <img id="logo" src="/style/logo.png" alt="Logo">
      </a>
      <?php if(!$frontpage and !$fourofour) { ?>
        <a id="ribbon" href="#related">
          <img src="/style/ribbon.png" alt="Bånd med teksten 'Alle eventyr'">
        </a>
      <?php } ?>
    </div>
  </div>

  <ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>
  <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

  <div class="eventyr wrapper">
    <div class="eventyr_deco">
      <div class="eventyr_deco_two">
        <?php if(!$frontpage) { ?>
        <div class="eventyr_header">
          <?php if(!$fourofour) {
            echo "<img src='" . $currentStory["image"] . "' alt='Illustrasjonsfoto til eventyret.'>";
          } ?>
          <h1><?php echo $subPage; ?></h1>
          <? if(!$fourofour) { ?>
            <div id="tags">
              et eventyr om
              <?php
                // LIST TAGS FOR CURRENT STORY
                $taglist = "";
                foreach($currentStory["tags"] as $tag) {
                  if ($tag == $currentStory["tags"][0]) {
                    $taglist .=  $tag;
                  }
                  else if ($tag == end($currentStory["tags"])) {
                    $taglist .= " og " . $tag;
                  }
                  else {
                    $taglist .= ", " . $tag;
                  }
                }
                echo $taglist;
              ?>
            </div>
          <?php } ?>
        </div>
        <?php } else { ?>
          <img src="/bilde.png" alt="Illustrasjonsfoto til eventyret.">
        <?php } ?>

        <div class="audio">
          <!--<audio controls style="width: 100%">
            <source src="">
            <source src="">
            <source src="">
          </audio> -->
        </div>

        <div class="tekst">
