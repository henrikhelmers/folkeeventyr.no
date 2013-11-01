<?php

  setlocale(LC_ALL, 'no_NO.UTF-8');
  header ('Content-type: text/html; charset=utf-8');

  include("markdown.php");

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

        $output .= "<?php \$subPage = '" . $storyTitle . "'; ?>\n";
        $output .= "<?php include('../header.php'); ?>\n";
        $output .= SmartyPants(Markdown($story));

        $output .= "<?php include('../footer.php'); ?>\n";


        $storyFolder = getcwd() . "/" . $filename;
        if (file_exists($storyFolder) and is_dir($storyFolder));
        else mkdir($storyFolder, 0755);


        $fp = fopen($storyFolder . "/index.php", 'w');
        fwrite($fp, $output);
        fclose($fp);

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

  $fpp = fopen(getcwd() . "/stories.json", 'w');
  fwrite($fpp, json_encode($feed));
  fclose($fpp);

?>
