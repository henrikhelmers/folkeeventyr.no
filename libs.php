<?php

#LIST STORIES PER TAG
function StoryLinksByTag($storytags, $currenttag, $stories) {
	$output = "";

  foreach($stories as $story) {
    $hastag = false;

    foreach($story["tags"] as $storytag) {
      if ($currenttag == $storytag) {
	    	$output .= "<a href='" . $story["path"] . "'>" . $story["title"] . "</a>";
	    }
	  }
  }

	return $output;
}





?>
