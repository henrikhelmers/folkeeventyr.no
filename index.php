<?php $subPage="Norske folkeeventyr"; ?>
<?php include("header.php");?>

<?php
/*
$stories = json_decode(file_get_contents("stories.json"),true);

foreach($stories as $story) {
  echo '<a href="'. $story['path'] .'">'. $story['title'] .'</a>';
  echo '<p>Tagger: ';
  foreach($story['tags'] as $tag) {
    echo '<span>'. $tag .' </span>';
  }
  echo '</p>';
}

*/
?>
  <br>
  <img class="separator" src="/style/end_deco.png" width="1000" height="900" alt="Separator">
  <br>
  
  <h1>Om Norske Folkeeventyr</h1>
  <p>
    Målet er å ivareta og dele norske folkeventyr på digitale flater.
    Sidene er spesielt tilpasset lesing på nettbrett, og ser best ut
    i en moderne nettleser. Norske Opera anbefales. Mer og rikere
    multimediainnhold vil bli lagt til. <strong>God fornøyelse!</strong>
  </p>
  
  <p>
    Eventyrene og illustrasjonene (verk av bl.a. Kittelsens og Werenskiold)
    ansees for å være <a href="http://no.wikipedia.org/wiki/Offentlig_eiendom">
    falt i det fri</a>. Øvrig utsmykning og design er av
    <a href="http://www.helmersworks.com/about/">Henrik Helmers</a>.
  </p>
  <a class="helmersworks" href="http://www.helmersworks.com"> 
    <img src="/style/helmersworks.png" alt="helmersworks.com">
    <span>helmersworks.com</span>
  </a>

<?php include("footer.php");?>