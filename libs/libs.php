<?php

# LIST STORIES PER TAG
function StoryLinksByTag($storytags, $currenttag, $stories, $showimages = false) {
	$output = "";

  foreach($stories as $story) {
    $hastag = false;

    foreach($story["tags"] as $storytag) {
      if ($currenttag == $storytag) {
        if ($showimages) {
          $output .= "<a href='" . $story["path"] . "'>";
          $output .= "<img src='" . $story["image"] . "' alt='Illustrasjonsfoto til " . $story["title"] . "'>";
          $output .= "<span>" . htmlentities($story["title"]) . "</span>";

          $output .= "</a>";
        }
        else {
          $intro = $story['raw'];
          $intro = substr($intro, 0, strpos($intro, ' ', 200) );
          $output .= "<a href='" . $story["path"] . "'>" .
                     '<span>' . htmlentities($story["title"]) . '</span>' .
                     // '<span>' . $intro) . '</span>' .
                     "</a>";

        }
	    }
	  }
  }

	return $output;
}



# ADD DEFINITIONS FOR WORDS IN LIST
function defineWords($text, $definitionList) {

  if ( count($definitionList) > 0) {
    foreach($definitionList as $word => $definition) {

      $markup = '<dfn title="' . $definition . '">';
      # CASE INSENSITIVE REGEX MATCHING
      $text = preg_replace('/\b' . preg_quote($word, "/") . '\b/i', $markup . "\$0</dfn>", $text);

    }
  }
  return $text;
}



# HEADER
function printHeader($storyTitle) {
  $output = "";

  $output .= '
    <!doctype html>
    <html lang="no">
    <head>

      <meta charset="utf-8">
      <meta name="author" content="Henrik Helmers, www.henrikhelmers.no">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <meta property="og:type" content="website">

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
          ga.src = ("https:" == document.location.protocol ? "https://" : "http://") + "stats.g.doubleclick.net/dc.js";
          var s = document.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ga, s);
        })();
      </script>

    </head>';

  return $output;
}


# FOOTER
function printFooter() {
  $output = "";

  $output .= '
            </div>
          </div>
        </div>
      </article>
      <a class="pikselert" href="http://pikselert.no">
        <img src="/style/pikselert_logo_white_color.png" alt="Logo for Pikselert" aria-hidden="true">
        <span>pikselert.no</span>
      </a>

      <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

    </body>
    </html>';

  return $output;
}



# SAFE NORSK WORDS
function safeNorsk ($word) {
  $word = mb_strtolower($word, "UTF-8");
  $word = str_replace(' ', '_', $word);
  $word = str_replace('ø', 'oe', $word);
  $word = str_replace('æ', 'ae', $word);
  $word = str_replace('å', 'aa', $word);

  return $word;
}



?>


