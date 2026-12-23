# Folkeeventyr.no

Norske folkeeventyr med illustrasjoner fra Asbjørnsen og Moe sin tid. Bygget med Jekyll og publisert på <https://folkeeventyr.no>.

## Kom i gang

Oppsettet forutsetter macOS med [Homebrew](https://brew.sh). `bin/image-sizes` bruker blant annet macOS-varianten av `iconv`.

```sh
brew install ruby@3.3 imagemagick
```

Homebrew legger ikke `ruby@3.3` i PATH. Uten neste linje bruker `bundle` systemets gamle Ruby, og bygget feiler. Legg den gjerne i `~/.zshrc`:

```sh
export PATH="$(brew --prefix ruby@3.3)/bin:$PATH"
```

Installer Bundler-versjonen fra `Gemfile.lock`, så gemene. De havner i `vendor/bundle`.

```sh
gem install bundler:4.0.23
bundle install
bundle exec jekyll serve
```

Slik bygger og sjekker du som CI gjør:

```sh
JEKYLL_ENV=production bundle exec jekyll build --baseurl ""
bin/check
```

Begge krever UTF-8-locale. Står ikke `LANG` eller `LC_ALL` til UTF-8 i skallet, feiler bygget med `Encoding::UndefinedConversionError`. Sett i så fall `export LANG=en_US.UTF-8 LC_ALL=en_US.UTF-8` først.

`bin/check` kjører html-proofer og fanger i tillegg filnavn i feil Unicode-form, utdaterte bildestørrelser, tagger som ikke er lister, bildeinkluderinger som ikke viser noe, sider som mangler i sitemapen og feil i kildefeltene.

Hver push til `main` bygges, sjekkes og publiseres via GitHub Actions.

## Innhold

- `_eventyr/`: ett eventyr per fil, `<slug>.md`. En avslutningsformel som «snipp snapp snute» står i eget avsnitt med `{: .slutt}` på linjen under.
- `_data/images.yml`: tittel, kunstner og annen info om hvert bilde i `images/`.
- `_data/image_sizes.yml`: bildestørrelser. Generer på nytt med `bin/image-sizes` (krever ImageMagick) når du legger til bilder.
- `_data/samlinger.yml`: utgavene eventyrene er hentet fra, med tittel, år, forfattere og URN hos Nasjonalbiblioteket. `nb_forskyvning` legges til et trykt sidetall for å få `?page=` hos nb.no, som teller bildene fra 0.
- `_data/ordliste.yml`: uvanlige ord med forklaring. Et eventyr som bruker et av ordene, får dem forklart under «Uvanlige ord» nederst, med et tall i teksten som lenker dit. Ordet må stå som et helt ord, så list bøyningsformene i `former`, for eksempel `[niste, nista, nisten, nisteskreppen]`.
- `<tag>/index.html`: én side per tag, med `layout: tag_index`.

### Kilder i et eventyr

Med `kilde` og `om` i front matter får eventyret en seksjon «Om eventyret» nederst, med lenke til originalen hos Nasjonalbiblioteket. `om` vises også på tagsidene, så den skal friste uten å røpe slutten. Interessante fakta kan stå i `bakgrunn`, som bare vises på eventyrsiden:

```yaml
kilde:
  samling: ny_samling     # nøkkel i _data/samlinger.yml
  nr: 82                  # nummer i samlingen
  side: 101               # trykt sidetall, gir lenke rett til siden hos NB
  atu: "1641"             # eventyrtype, alltid i anførselstegn
  engelsk: The Charcoal Burner
om: >
  Hvem det handler om og hva som står på spill, på 90–130 tegn.
bakgrunn: >               # valgfritt
  Slektskap, uttrykk eller annet interessant, på høyst 130 tegn.
```
