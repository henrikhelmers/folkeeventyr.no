<?php
  $subPage="Eventyr ikke funnet";
  include("header.php");

  /* CREATE INDEX */
  foreach($tags as $tag => $val) {
    $output .= "<div class='category'>";
    $output .= "<h2>" . $tag . "</h2>";
    foreach($stories as $story) {
      $hastag = false;
      foreach($story["tags"] as $storytag) {
        if ($tag == $storytag) {
          $hastag = true;
        }
      }
      if ($hastag) {
        $output .= "<a href='" . $story["path"] . "'>" . $story["title"] . "</a>";
      }
    }
    $output .= "</div>";
  }
?>

  <p>
    Leter du etter et eventyr? Da må du prøve igjen.
  <br>
    Kanskje et av eventyrene nedenfor kan falle i smak?
  </p>
  <br>
  <br>

<?php
  /* PRINT INDEX */
  echo '<div id="index">' . $output . '</div>';

  include("footer.php");
?>
