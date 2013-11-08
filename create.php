<?php
  setlocale(LC_ALL, 'no_NO.UTF-8');
  header ('Content-type: text/html; charset=utf-8');

  include("markdown.php");
  include("libs.php");

  $sourceFolder = realpath("eventyr");
  $storyFiles = scandir($sourceFolder);
  $feed = array();

  foreach($storyFiles as $file) {
    if ($file === '.' or $file === '..' or $file === '.DS_Store') continue;
    else {
      $filepath = $sourceFolder . "/" . $file;

      if ((substr($file,-2) == "md")) {
        $feedItem = array();
        $filename = substr($file, 0, -3);
        $storyImage = $filename . ".png";
        $storyLines =  file($filepath);
        $storyTitle = trim($storyLines[0]);
        $storyTags = explode(",", (substr($storyLines[1], 0, -1)));
        $storyTags = array_filter(array_map('trim', $storyTags));

        $feedItem["title"] = $storyTitle;
        $feedItem["path"] = "/" . $filename;
        $feedItem["tags"] = $storyTags;

        if(file_exists( $sourceFolder . "/" . $storyImage )) {
          $feedItem["image"] = "/eventyr/" . $storyImage;
        }

        array_push($feed, $feedItem);
      }
    }
  }


  // $fpp = fopen(getcwd() . "/stories.json", 'w');
  // fwrite($fpp, json_encode($feed));
  // fclose($fpp);

  foreach($storyFiles as $file) {
    if ($file === '.' or $file === '..' or $file === '.DS_Store') continue;
    else {
      $filepath = $sourceFolder . "/" . $file;

      if ((substr($file,-2) == "md")) {

        $filename = substr($file, 0, -3);
        $storyname = str_replace("_", " ", $filename);
        $story = "";
        $output = "";
        $storyImage = $filename . ".png";

        $storyLines =  file($filepath);
        $storyTitle = trim($storyLines[0]);
        $storyTags = explode(",", (substr($storyLines[1], 0, -1)));
        $storyTags = array_filter(array_map('trim', $storyTags));

        array_splice($storyLines, 0, 2);

        foreach($storyLines as $storyLine) {
          $story .= $storyLine;
        }

        // BEGIN PROCESSING PAGE
        $frontpage = false;
        $fourofour = false;

        if($storyTitle == "Alle eventyr") $frontpage = true;
        if($storyTitle == "Eventyr ikke funnet") $fourofour = true;

        /* READ STORIES FROM JSON */
        //$stories = json_decode(file_get_contents(realpath($_SERVER["DOCUMENT_ROOT"] . "/stories.json")),true);
        $stories = $feed;
        $tags = array();
        $currentStory;
        $currentTags = array();

        /* FIND UNIQUE TAGS */
        foreach($stories as $storyItem) {
          foreach($storyItem["tags"] as $tag) {
            array_push($tags, $tag);
          }
          // SET CURRENT STORY
          if($storyItem["title"] == $storyTitle) {
            $currentStory = $storyItem;
          }
        }

        /* SORT TAGS BY FREQUENCY, REMOVE DUPLICATES */
        $tags = array_count_values($tags);
        arsort($tags);

      $output .= '
      <!doctype html>
      <html lang="no">
      <head>

        <meta charset="utf-8">
        <meta name="author" content="Henrik Helmers, www.henrikhelmers.no">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

        <meta property="og:type" content="website">
        <meta property="og:image" content="http://folkeeventyr.no/eventyr' . $storyImage . '>

        <title>' . $storyTitle . ' | Norske folkeeventyr for barn og voksne</title>

        <!--[if lte IE 8]>
          <script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <link rel="stylesheet" href="/style/style.css">
        <script type="text/javascript">
          var _gaq = _gaq || [];
          _gaq.push(["_setAccount", "UA-XXXXXXX-X"]);
          _gaq.push(["_trackPageview"]);

          (function() {
            var ga = document.createElement("script"); ga.type = "text/javascript"; ga.async = true;
            ga.src = ("https:" == document.location.protocol ? "https://ssl" : "http://www") + ".google-analytics.com/ga.js";
            var s = document.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ga, s);
          })();
        </script>

      </head>

      <body>

        <div id="header">
          <div class="wrapper">
            <a href="/">
              <img id="logo" src="/style/logo.png" alt="Logo">
            </a>';
            if(!$frontpage and !$fourofour) {
              $output .= '<a id="ribbon" href="#related">
                <img src="/style/ribbon.png" alt="Bånd med teksten \'Alle eventyr\'">
              </a>';
            }
          $output .= '</div>
        </div>

        <ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

        <div class="eventyr wrapper">
          <div class="eventyr_deco">
            <div class="eventyr_deco_two">';
            if(!$frontpage) {
              $output .= '
              <div class="eventyr_header">';
                if(!$fourofour) {
                  $output .= "<img src='/eventyr/" . $storyImage . "' alt='Illustrasjonsfoto til eventyret.'>";
                }
                $output .= '
                <h1><?php echo $storyTitle; ?></h1>';
                if(!$fourofour) {
                  $output .= '<div id="tags">
                    et eventyr om ';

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

                    $output .= $taglist;

                  $output .= '</div>';
                }

              $output .= '</div>';

              } else {
                $output .= "<img src='/eventyr/" . $storyImage . "' alt='Illustrasjonsfoto til eventyret.'>";
              }

              $output .= '<div class="audio">
                <!--<audio controls style="width: 100%">
                  <source src="">
                  <source src="">
                  <source src="">
                </audio> -->
              </div>

              <div class="tekst">';

        if ($frontpage) {

          $output .= "<div id='index'>";

          $taglist = array();
          foreach($tags as $tag => $val) {
            array_push($taglist, $tag);
          }
          foreach($taglist as $tag) {
            $output .= "<div class='category'>";
            $output .= "<h2>" . $tag . "</h2>";
            $output .= StoryLinksByTag($taglist, $tag, $stories);
            $output .= "</div>";
          }

          $output .= "</div>";
        }

        $output .= SmartyPants(Markdown($story));

        if ($fourofour) {

          $output .= "<div id='index'>";

          $taglist = array();
          foreach($tags as $tag => $val) {
            array_push($taglist, $tag);
          }
          foreach($taglist as $tag) {
            $output .= "<div class='category'>";
            $output .= "<h2>" . $tag . "</h2>";
            $output .= StoryLinksByTag($taglist, $tag, $stories);
            $output .= "</div>";
          }

          $output .= "</div>";
        }


        if (!$frontpage and !$fourofour) {
          $output .= '<p id="finish">
            <span>Snipp, snapp, snute, så var eventyret ute.</span>
            <img class="separator" src="/style/end_deco.png" alt="Separator">
          </p>';

          $output .= "<div id='related'>";

          foreach($currentStory["tags"] as $tag) {
            $output .= "<div class='category'>";
            $output .= "<h3>Flere eventyr om " . $tag . "</h3>";
            $output .= StoryLinksByTag($currentStory["tags"], $tag,  $stories);
            $output .= "</div>";
          }

          $output .= "</div>";

        } else {
          $output .= '<p id="finish">
            <img class="separator" src="/style/end_deco.png" alt="Separator">
          </p>';
        }


        /* PRINT INDEX */
        //echo '<div id="related">' . $output . '</div>';
      $output .= '
          </div>
        </div>
      </div>
    </div>
    <a class="pikselert" href="http://pikselert.no">pikselert.no</a>

    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

  </body>
</html>';


        if ($frontpage) {
          $fp = fopen(getcwd() . "/index.html", 'w');
        }
        else if ($fourofour) {
          $fp = fopen(getcwd() . "/404.html", 'w');
        }
        else {
          $storyFolder = getcwd() . "/" . $filename;
          if (file_exists($storyFolder) and is_dir($storyFolder));
          else mkdir($storyFolder, 0755);

          $fp = fopen($storyFolder . "/index.html", 'w');
        }

        fwrite($fp, $output);
        fclose($fp);


      }
    }
  }


?>
