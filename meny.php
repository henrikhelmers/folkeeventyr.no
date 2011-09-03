  <section id="eventyrliste">
    <a id="el_trigger" onClick="$('#el_liste').fadeToggle('fast');">Velg eventyr</a>
    <ul id="el_liste">

      <li<?php if ($subPage=="Askeladden som kappåt med trollet") echo " class=\"aktiv\""; ?>>
        <a href="/askeladden_kappaat">Askeladden som kappåt med trollet</a>
      </li>

      <li<?php if ($subPage=="Askeladden og de gode hjelperne") echo " class=\"aktiv\""; ?>>
        <a href="/askeladden_hjelperne">Askeladden og de gode hjelperne</a>
      </li>

      <li<?php if ($subPage=="Askeladden som stjal sølvendene til trollet") echo " class=\"aktiv\""; ?>>
        <a href="/askeladden_stjal">Askeladden som stjal sølvendene til trollet</a>
      </li>
<!--
      <li<?php if ($subPage=="Per, Pål og Espen Askeladd") echo " class=\"aktiv\""; ?>>
        <a href="/per_paal_espen_askeladd">Per, Pål og Espen Askeladd</a>
      </li>

      <li<?php if ($subPage=="Den syvende far i huset") echo " class=\"aktiv\""; ?>>
        <a href="/syvende_far">Den syvende far i huset</a>
      </li>

      <li<?php if ($subPage=="De tre bukkene Bruse") echo " class=\"aktiv\""; ?>>
        <a href="/bukkene_bruse">De tre bukkene Bruse</a>
      </li>

      <li<?php if ($subPage=="Bamse Brakar") echo " class=\"aktiv\""; ?>>
        <a href="/bamse_brakar">Bamse Brakar</a>
      </li>

      <li<?php if ($subPage=="De skulle ha åker i sameie") echo " class=\"aktiv\""; ?>>
        <a href="/aaker_sameie">De skulle ha åker i sameie</a>
      </li>

      <li<?php if ($subPage=="De vedder om flesk og humlebol") echo " class=\"aktiv\""; ?>>
        <a href="/vedder_om_flesk">De vedder om flesk og humlebol</a>
      </li>

      <li<?php if ($subPage=="Dumme menn og troll til kjerringer") echo " class=\"aktiv\""; ?>>
        <a href="/dumme_menn">Dumme menn og troll til kjerringer</a>
      </li>

      <li<?php if ($subPage=="God dag, mann! - Økseskaft") echo " class=\"aktiv\""; ?>>
        <a href="/god_dag_mann_oekseskaft">God dag, mann! - Økseskaft</a>
      </li>

      <li<?php if ($subPage=="Grisen og levemåten hans") echo " class=\"aktiv\""; ?>>
        <a href="/grisen_og_levemaaten">Grisen og levemåten hans</a>
      </li>

      <li<?php if ($subPage=="Hårslå, som aldri ville hjem gå") echo " class=\"aktiv\""; ?>>
        <a href="/haarslaa_hjem_gaa">Hårslå, som aldri ville hjem gå</a>
      </li>

      <li<?php if ($subPage=="Mumle Gåsegg") echo " class=\"aktiv\""; ?>>
        <a href="/mumle_gaasegg">Mumle Gåsegg</a>
      </li>

      <li<?php if ($subPage=="Smørbukk") echo " class=\"aktiv\""; ?>>
        <a href="/smoerbukk">Smørbukk</a>
      </li>

      <li<?php if ($subPage=="Reve-enka") echo " class=\"aktiv\""; ?>>
        <a href="/reveenka">Reve-enka</a>
      </li>

      <li<?php if ($subPage=="Reven som gjeter") echo " class=\"aktiv\""; ?>>
        <a href="/reven_gjeter">Reven som gjeter</a>
      </li>

      <li<?php if ($subPage=="Reven snyter bjørnen for julekosten") echo " class=\"aktiv\""; ?>>
        <a href="/reven_snyter_bjoernen">Reven snyter bjørnen for julekosten</a>
      </li>

      <li<?php if ($subPage=="Tyrihans som fikk kongsdatteren til å le") echo " class=\"aktiv\""; ?>>
        <a href="/tyrihans">Tyrihans som fikk kongsdatteren til å le</a>
      </li>

      <li<?php if ($subPage=="Veslefrikk med fela") echo " class=\"aktiv\""; ?>>
        <a href="/veslefrikk">Veslefrikk med fela</a>
      </li>

      <li<?php if ($subPage=="Tommeliten") echo " class=\"aktiv\""; ?>>
        <a href="/tommeliten">Tommeliten</a>
      </li>

      <li<?php if ($subPage=="Soria Moria slott") echo " class=\"aktiv\""; ?>>
        <a href="/soria_moria">Soria Moria slott</a>
      </li>

      <li<?php if ($subPage=="Slipp granrot og ta i revefot") echo " class=\"aktiv\""; ?>>
        <a href="/slipp_granrot">Slipp granrot og ta i revefot</a>
      </li>

      <li<?php if ($subPage=="Prinsessen som ingen kunne målbinde") echo " class=\"aktiv\""; ?>>
        <a href="/prinsessen_maalbinde">Prinsessen som ingen kunne målbinde</a>
      </li>

      <li<?php if ($subPage=="Presten og klokkeren") echo " class=\"aktiv\""; ?>>
        <a href="/presten_og_klokkeren">Presten og klokkeren</a>
      </li>

      <li<?php if ($subPage=="Pannekaken") echo " class=\"aktiv\""; ?>>
        <a href="/pannekaken">Pannekaken</a>
      </li>

      <li<?php if ($subPage=="Østenfor sol og vestenfor måne") echo " class=\"aktiv\""; ?>>
        <a href="/oestenfor_sol">Østenfor sol og vestenfor måne</a>
      </li>

      <li<?php if ($subPage=="Haren som hadde vært gift") echo " class=\"aktiv\""; ?>>
        <a href="/haren_hadde_vaert_gift">Haren som hadde vært gift</a>
      </li>

      <li<?php if ($subPage=="Hvorfor bjørnen er stubbrumpet") echo " class=\"aktiv\""; ?>>
        <a href="/bjoernen_stubbrumpet">Hvorfor bjørnen er stubbrumpet</a>
      </li>

      <li<?php if ($subPage=="Kjerringa mot strømmen") echo " class=\"aktiv\""; ?>>
        <a href="/kjerringa_mot_stroemmen">Kjerringa mot strømmen</a>
      </li>

      <li<?php if ($subPage=="Kvitebjørn kong Valemon") echo " class=\"aktiv\""; ?>>
        <a href="/kvitebjoern_kong_valemon">Kvitebjørn kong Valemon</a>
      </li>

      <li<?php if ($subPage=="Mannen som skulle stelle hjemme") echo " class=\"aktiv\""; ?>>
        <a href="/mannen_skulle_stelle_hjemme">Mannen som skulle stelle hjemme</a>
      </li>

      <li<?php if ($subPage=="Mikkel vil smake hestekjøtt") echo " class=\"aktiv\""; ?>>
        <a href="/mikkel_vil_smake_hestekjoett">Mikkel vil smake hestekjøtt</a>
      </li>
-->

    </ul>
  </section>