<?php
  setlocale(LC_ALL, 'no_NO.UTF-8');
  header ('Content-type: text/html; charset=utf-8');

  ini_set('display_startup_errors',1);
  ini_set('display_errors',1);
  error_reporting(-1);

  include("libs/smartypants.php");
  include("libs/markdown.php");
  include("libs/libs.php");

  $sourceFolder = realpath("eventyr");
  $storyFiles = scandir($sourceFolder);
  $stories = array();
  $tags = array();
  $definitionList = array();
  if (file_exists("definisjoner.json")) {
    $definitionList = json_decode(file_get_contents("definisjoner.json"));
  }

  // POPULATE THE FEED
  foreach($storyFiles as $file) {
    if ($file === '.' or $file === '..' or $file === '.DS_Store') continue;
    else {
      $filepath = $sourceFolder . "/" . $file;

      if ((substr($file,-2) == "md")) {
        $story = array();
        $filename = substr($file, 0, -3);
        $storyImage = $filename . ".png";
        $storyLines =  file($filepath);
        $storyTitle = trim($storyLines[0]);
        $storyTags = explode(",", (substr($storyLines[1], 0, -1)));
        $storyTags = array_filter(array_map('trim', $storyTags));
        $storyText = "";

        if ( file_exists($sourceFolder . "/" . $filename . ".mp3") ) {
          $story["audio"] = "/eventyr/" . $filename . ".mp3";
        }

        foreach($storyTags as $tag) {
          array_push($tags, $tag);
        }

        array_splice($storyLines, 0, 2);
        foreach($storyLines as $storyLine) {
          $storyText .= $storyLine;
        }

        // ENCODES NORWEGIAN CHARACTERS, ADDS DEFINITIONS
        // CONVERTS TO MARKDOWN, USES SMARTYPANTS TYPOGRAPHER
        $storyText = htmlentities($storyText, ENT_NOQUOTES);
        $storyText = defineWords($storyText, $definitionList);
        $storyText = Markdown($storyText);
        $storyText = SmartyPants($storyText);

        $intro = strip_tags($storyText);
        $intro = substr($intro, 0, strpos($intro, ' ', 140) );

        $story["title"] = $storyTitle;
        $story["path"] = "/" . $filename;
        $story["tags"] = $storyTags;
        $story["text"] = $storyText;
        $story["intro"] = $intro;
        $story["image"] = "";


        if(file_exists( $sourceFolder . "/" . $storyImage )) {
          $story["image"] = "/eventyr/" . $storyImage;
        }

        array_push($stories, $story);
      }
    }
  }

  /* SORT TAGS BY FREQUENCY, REMOVE DUPLICATES */
  $tags = array_count_values($tags);
  arsort($tags);


  /* CREATE TAG PAGES */
  $tagpages = array();
  foreach($tags as $tag => $val) {
    array_push($tagpages, $tag);
  }

  foreach($tagpages as $tag) {
    $output = printHeader("Eventyr om " . $tag);
    $output .= '
    <body>
      <div id="header">
        <div class="wrapper">
          <a href="/">
            <span id="logotext">folkeeventyr.no</span>
            <img id="logo" aria-hidden="true" src="/style/logo.png" alt="Logo for folkeeventyr.no">
          </a>
          <a id="ribbon" href="/">
            <img src="/style/ribbon.png" alt="Bånd med teksten «Flere eventyr»">
          </a>
        </div>
      </div>

      <ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>
      <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

      <article class="eventyr wrapper">
        <div class="eventyr_deco">
          <div class="eventyr_deco_two">';

    $output .= "<div class='singlecategory'>";
    $output .= "<h1>Alle eventyr med " . $tag . "</h1>";
    $output .= StoryLinksByTag($tagpages, $tag, $stories, true);
    $output .= "</div>";
    $output .= printFooter();

    $tagFolder = getcwd() . "/" .  safeNorsk($tag);

    if (file_exists($tagFolder) and is_dir($tagFolder));
    else mkdir($tagFolder, 0755);

    $fp = fopen($tagFolder . "/index.html", 'w');
    fwrite($fp, $output);
    fclose($fp);
  }


  /* CREATE STORY PAGES */
  foreach($stories as $story) {
    $output = "";

    // BEGIN PROCESSING PAGE
    $frontpage = false;
    $fourofour = false;

    if($story['title'] == "Alle eventyr") $frontpage = true;
    if($story['title'] == "Eventyr ikke funnet") $fourofour = true;

    $output .= printHeader($story['title']);
    $output .= '
    <body>
      <div id="header">
        <div class="wrapper">
          <a href="/">
          <span id="logotext">folkeeventyr.no</span>
          <img id="logo" aria-hidden="true" src="/style/logo.png" alt="Logo for folkeeventyr.no">
          </a>';
    if(!$frontpage and !$fourofour) {
      $output .= '<a id="ribbon" href="#related">
                    <img src="/style/ribbon.png" alt="Bånd med teksten «Flere eventyr»">
                  </a>';
    }
    $output .= '</div></div>
                <ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

                <article class="eventyr wrapper">
                  <div class="eventyr_deco">
                    <div class="eventyr_deco_two">';

    if(!$frontpage) {

      if(!$fourofour) {
        $output .= "<figure class=\"storyimage\"><img src='" . $story['image'] . "' alt='Illustrasjon til " . $story['title'] . ".'></figure>";
      }

      $output .= '<h1>' . $story['title'] . '</h1>';
      if(!$fourofour) {
        $output .= '<aside id="tags">
          et eventyr om ';

          // LIST TAGS FOR CURRENT STORY
          $taglist = "";
          foreach($story['tags'] as $tag) {
            if ($tag == $story['tags'][0]) {
              $taglist .=  $tag;
            }
            else if ($tag == end($story['tags'])) {
              $taglist .= " og " . $tag;
            }
            else {
              $taglist .= ", " . $tag;
            }
          }

          $output .= $taglist;

        $output .= '</aside>';
        $output .= '<div class="ornament" aria-hidden="true">RQPPOS</div>';

      }

    } else {
      $output .= "<figure class=\"storyimage\"><img src='" . $story['image'] . "' alt='Trollet marsjerer nedover Karl Johans gate. Illustrasjon.'></figure>";
      $output .= "<h1>folkeeventyr.no</h1>";
      $output .= "<p class=\"intro\">Spennende norske folkeeventyr for store og små barn med illustrasjoner fra Asbjørnsen og Moe sin tid.</p>";
      $output .= '<div class="ornament" aria-hidden="true">ACBCD</div>';
    }

    if ( isset($story["audio"]) ) {
      $output .= '<div id="lydbok">
                    <audio id="lydbok-audio">
                      <source src="' . $story["audio"] . '">
                    </audio>
                    <a href="#" id="lydbok-kontroll"></a>
                    <h2>Eventyret som lydbok</h2>
                    <p>
                      Hør eventyret lest av Morten Bilet. Dette er en variant av
                      eventyret med noen språklige forenklinger.
                    </p>
                    <script>
                      document.getElementById("lydbok-kontroll").onclick = function () {
                        var lbContainer = document.getElementById("lydbok"),
                            lbAudio = document.getElementById("lydbok-audio");
                        if (lbContainer.className === "playing") {
                          lbContainer.className = "paused";
                          lbAudio.pause();
                          _gaq.push(["_trackEvent", "Audio", "Pause", "' . $story["title"] .'"]);
                        }
                        else {
                          lbContainer.className = "playing";
                          lbAudio.play();
                          _gaq.push(["_trackEvent", "Audio", "Play", "' . $story["title"] .'"]);
                        }
                        return false;
                      };
                    </script>
                  </div>';
    }


    $output .= '<div class="tekst">';

    if ($frontpage) {
      $output .= "<div id='index'>";

      foreach($tagpages as $tag) {
        $output .= "<div class='category'>";
        $output .= "<a href='/" . safeNorsk($tag) . "/'><h2>" . $tag . "</h2></a>";
        $output .= StoryLinksByTag($tagpages, $tag, $stories);
        $output .= '<div class="ornament" aria-hidden="true">S</div>';
        $output .= "</div>";
      }

      $output .= "</div>";
    }

    $output .= "<div class='raw'>" . $story['text'] . "</div>";


    if ($fourofour) {
      $output .= "<div id='index'>";

      foreach($tagpages as $tag) {
        $output .= "<div class='category'>";
        $output .= "<a href='/" . safeNorsk($tag) . "/'><h2>" . $tag . "</h2></a>";
        $output .= StoryLinksByTag($tagpages, $tag, $stories);
        $output .= '<div class="ornament separator" aria-hidden="true">S</div>';

        $output .= "</div>";
      }
      $output .= "</div>";
    }


    if (!$frontpage and !$fourofour) {
      $output .= '<div id="finish">
                    <p>Snipp, snapp, snute, så var eventyret ute.</p>
                    <div class="ornament separator" aria-hidden="true">RSOPPQRS</div>
                  </div>';

      $output .= '<ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>';
      $output .= '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';

      $output .= "<div id='related'>";
      foreach($story['tags'] as $tag) {
        $output .= "<div class='category'>";
        $output .= "<a href='/" . safeNorsk($tag) . "/'><h3>Flere eventyr om " . $tag . "</h3></a>";
        $output .= StoryLinksByTag($story["tags"], $tag,  $stories);
        $output .= '<div class="ornament" aria-hidden="true">S</div>';
        $output .= "</div>";
      }
      $output .= "</div>";
    }

    else {
      $output .= '<div id="finish">
                    <div class="ornament separator" aria-hidden="true">RSOPPQRS</div>
                  </div>';
    }

    $output .= printFooter();

    if ($frontpage) {
      $fp = fopen(getcwd() . "/index.html", 'w');
    }
    else if ($fourofour) {
      $fp = fopen(getcwd() . "/404.html", 'w');
    }
    else {
      $storyFolder = getcwd() .  $story["path"];
      if (file_exists($storyFolder) and is_dir($storyFolder));
      else mkdir($storyFolder, 0755);

      $fp = fopen($storyFolder . "/index.html", 'w');
    }

    fwrite($fp, $output);
    fclose($fp);
  }

?>
