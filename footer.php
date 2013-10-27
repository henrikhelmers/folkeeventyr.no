            <?php if (!$frontpage and !$fourofour) { ?>
              <p id="finish">
                <span>Snipp, snapp, snute, så var eventyret ute.</span>
                <img class="separator" src="/style/end_deco.png" alt="Separator">
              </p>
              <?php
                /* CREATE INDEX */
                foreach($currentStory["tags"] as $tag) {
                  $output .= "<div class='category'>";
                  $output .= "<h3>Flere eventyr om " . $tag . "</h3>";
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
                echo '<div id="related">' . $output . '</div>';
              ?>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
    <a class="helmersworks" href="http://www.helmersworks.com">
      Helmersworks
    </a>

    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

  </body>
</html>
