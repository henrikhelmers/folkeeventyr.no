            <?php
              if (!$frontpage) {
                echo '<p id="finish">'.
                     '<span>Snipp, snapp, snute, så var eventyret ute.</span>'.
                     '<img class="separator" src="/style/end_deco.png" alt="Separator">'.
                     '</p>';
              }
            ?>
          </div>
        </div>
      </div>
    </div>
  </body>
  <script src="/js/prefixfree.min.js"></script>
  <script src="http://code.jquery.com/jquery.min.js"></script>
  <script src="/js/underscore-min.js"></script>
  <script src="/js/backbone-min.js"></script>

  <!--[if gte IE 8]>
    <script>
      // Adding support for .indexOf() to IE8 and below.
      if(!Array.prototype.indexOf){Array.prototype.indexOf=function(a){var b=this.length>>>0;var c=Number(arguments[1])||0;c=c<0?Math.ceil(c):Math.floor(c);if(c<0)c+=b;for(;c<b;c++){if(c in this&&this[c]===a)return c}return-1}}
    </script>
    <style>
      /* Removing borders on images. */
      img {border: 0}
    </style>
  <![endif]-->
  <script src="/js/main.js"></script>
</html>