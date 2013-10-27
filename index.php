<?php
  $subPage="Alle eventyr";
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

  /* PRINT INDEX */
  echo '<div id="index">' . $output . '</div>';

?>

  <br>
  <br>

  <h1>Om Norske Folkeeventyr</h1>
  <p>
    Målet er å ivareta og dele norske folkeeventyr på digitale flater.
    Sidene er spesielt tilpasset lesing på nettbrett, og ser best ut
    i en moderne nettleser. <strong>God fornøyelse!</strong>
  </p>


  <br>
  <img class="separator" src="/style/end_deco.png" width="1000" height="900" alt="Separator">
  <br>


<?php include("footer.php");?>
