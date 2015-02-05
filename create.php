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
  $feed = array();

  $definitionList = array();
  if (file_exists("definisjoner.json")) {
    $definitionList = json_decode(file_get_contents("definisjoner.json"));
  }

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


  /* READ STORIES FROM JSON */
  $stories = $feed;
  $tags = array();

  foreach($stories as $storyItem) {
    foreach($storyItem["tags"] as $tag) {
      array_push($tags, $tag);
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

        $currentStory;
        $currentTags = array();

        /* FIND UNIQUE TAGS */
        foreach($stories as $storyItem) {
          /*foreach($storyItem["tags"] as $tag) {
            array_push($tags, $tag);
          }*/
          // SET CURRENT STORY
          if($storyItem["title"] == $storyTitle) {
            $currentStory = $storyItem;
          }
        }

        array_splice($storyLines, 0, 2);

        foreach($storyLines as $storyLine) {
          $story .= $storyLine;
        }

        // BEGIN PROCESSING PAGE
        $frontpage = false;
        $fourofour = false;

        if($storyTitle == "Alle eventyr") $frontpage = true;
        if($storyTitle == "Eventyr ikke funnet") $fourofour = true;

      $output .= printHeader($storyTitle);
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
          $output .= '</div>
        </div>

        <ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

        <article class="eventyr wrapper">
          <div class="eventyr_deco">
            <div class="eventyr_deco_two">';
            if(!$frontpage) {
                if(!$fourofour) {
                  $output .= "<figure class=\"storyimage\"><img src='/eventyr/" . $storyImage . "' alt='Illustrasjon til " . $storyTitle . ".'></figure>";
                }
                $output .= '<h1>' . $storyTitle . '</h1>';
                if(!$fourofour) {
                  $output .= '<aside id="tags">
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

                  $output .= '</aside>';
                }

              } else {
                $output .= "<figure class=\"storyimage\"><img src='/eventyr/" . $storyImage . "' alt='Trollet marsjerer nedover Karl Johans gate. Illustrasjon.'></figure>";
                $output .= "<h1>folkeeventyr.no</h1>";
                $output .= "<p class=\"intro\">Spennende norske folkeeventyr for store og små barn med illustrasjoner fra Asbjørnsen og Moe sin tid.</p>";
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

          foreach($tagpages as $tag) {
            $output .= "<div class='category'>";
            $output .= "<a href='/" . safeNorsk($tag) . "/'><h2>" . $tag . "</h2></a>";
            $output .= StoryLinksByTag($tagpages, $tag, $stories);
            $output .= "<div class=\"flourish\"></div>";
            $output .= "</div>";
          }

          $output .= "</div>";
        }

        $storytext = htmlentities($story);
        $storytext = defineWords($storytext, $definitionList);
        $storytext = SmartyPants($storytext);
        $storytext = Markdown($storytext);

        $output .= "<div class='raw'>" . $storytext . "</div>";

        if ($fourofour) {

          $output .= "<div id='index'>";

          foreach($tagpages as $tag) {
            $output .= "<div class='category'>";
            $output .= "<a href='/" . safeNorsk($tag) . "/'><h2>" . $tag . "</h2></a>";
            $output .= StoryLinksByTag($tagpages, $tag, $stories);
            $output .= "<div class=\"flourish\"></div>";

            $output .= "</div>";
          }

          $output .= "</div>";
        }


        if (!$frontpage and !$fourofour) {
          $output .= '<p id="finish">
            <span>Snipp, snapp, snute, så var eventyret ute.</span>
            <img class="separator" src="/style/end_deco.png" alt="Separator">
          </p>';

          $output .= '<ins class="adsbygoogle eventyr-ad" data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"></ins>';
          $output .= '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';

          $output .= "<div id='related'>";

          foreach($currentStory["tags"] as $tag) {
            $output .= "<div class='category'>";
            $output .= "<a href='/" . safeNorsk($tag) . "/'><h3>Flere eventyr om " . $tag . "</h3></a>";
            $output .= StoryLinksByTag($currentStory["tags"], $tag,  $stories);
            $output .= "<div class=\"flourish\"></div>";
            $output .= "</div>";
          }

          $output .= "</div>";

        } else {
          $output .= '<p id="finish">
            <img class="separator" src="/style/end_deco.png" alt="Separator">
          </p>';
        }

      $output .= printFooter();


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
