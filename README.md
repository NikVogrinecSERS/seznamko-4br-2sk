# Seznamko

Seznamko je spletna aplikacija za skupno organiziranje nakupovalnih seznamov in opravil.

## Namen projekta

Ljudje pri skupnih nakupih pogosto uporabljajo več različnih komunikacijskih kanalov ali papirnate zapiske. Seznamko združi skupine, sezname in elemente na enem mestu. Člani skupine lahko ustvarjajo sezname, dodajajo nove elemente, jih urejajo in označujejo kot opravljene.

## Ciljna uporabnika

- družine,
- sostanovalci,
- prijatelji,
- druge skupine ljudi, ki skupaj organizirajo nakupe ali opravila.

## Glavne funkcionalnosti

- registracija, prijava in odjava uporabnikov,
- ustvarjanje skupin in dodajanje članov,
- upravljanje uporabniških vlog in pravic,
- ustvarjanje ter urejanje skupnih seznamov,
- dodajanje, urejanje in brisanje elementov,
- označevanje elementov kot opravljenih,
- skupen pregled sprememb med člani skupine.

## Podatkovni model

Aplikacija uporablja SQLite podatkovno bazo in entitete:

- **UPORABNIK** — podatki uporabniškega računa,
- **SKUPINA** — skupina uporabnikov,
- **ČLANSTVO** — povezava med uporabnikom in skupino,
- **SEZNAM** — seznam znotraj skupine,
- **ELEMENT** — posamezna postavka ali naloga na seznamu.

## Tehnologije

- **Backend:** PHP
- **Frontend:** HTML in CSS
- **Podatkovna baza:** SQLite

## Struktura projekta

- `public/` — javne PHP strani, CSS in slike,
- `includes/` — povezava z bazo, preverjanje prijave in skupni deli HTML-ja,
- `database/` — SQL shema in lokalna SQLite baza,
- `README.md` — opis projekta.

## Zagon lokalno

Predpogoj je nameščen PHP.

```bash
php -S localhost:8000 -t public