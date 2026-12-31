<?php require_once 'auth.php'; ?>
<!doctype html>
<html lang="pl">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light dark" />
    <script>
      try {
        var savedTheme = localStorage.getItem("vss-theme");
        if (savedTheme === "light" || savedTheme === "dark") {
          document.documentElement.setAttribute("data-theme", savedTheme);
        }
      } catch (e) {}
    </script>
    <link rel="icon" href="data:," />
    <title>VSSPRO v 2.17</title>
    <style>
      button, [role="button"], select, summary, input:not([type="checkbox"], [type="radio"]) { min-height: 2.25rem; }
      body { padding-bottom: max(env(safe-area-inset-bottom, 0px), var(--bottom-padding, 0px)); }
    </style>
    <style>
      :root {
        --bg: #e9edf1;
        --panel: #ffffff;
        --panel-border: #c9d2da;
        --ink: #17222b;
        --ink-soft: #4c5b68;
        --accent: #0277bd;
        --accent-ink: #ffffff;
        --field-bg: #f4f7f9;
        --ok: #1e7d32;
        --bad: #b3261e;
        color-scheme: light dark;
      }
      @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) {
          --bg: #12171c;
          --panel: #1c232a;
          --panel-border: #39434d;
          --ink: #e8eef3;
          --ink-soft: #a7b5c1;
          --accent: #38a3dd;
          --accent-ink: #0b141a;
          --field-bg: #242d35;
          --ok: #7bc47f;
          --bad: #f0908a;
        }
      }
      /* wymuszony motyw z przełącznika w panelu — wygrywa z ustawieniem systemowym;
         dotyczy tylko strony (panel i tło podglądu); arkusz .sheet ma na sztywno
         białe tło i czarny tekst, więc w obu motywach wygląda jak papier */
      :root[data-theme="light"] {
        --bg: #e9edf1;
        --panel: #ffffff;
        --panel-border: #c9d2da;
        --ink: #17222b;
        --ink-soft: #4c5b68;
        --accent: #0277bd;
        --accent-ink: #ffffff;
        --field-bg: #f4f7f9;
        --ok: #1e7d32;
        --bad: #b3261e;
        color-scheme: light;
      }
      :root[data-theme="dark"] {
        --bg: #12171c;
        --panel: #1c232a;
        --panel-border: #39434d;
        --ink: #e8eef3;
        --ink-soft: #a7b5c1;
        --accent: #38a3dd;
        --accent-ink: #0b141a;
        --field-bg: #242d35;
        --ok: #7bc47f;
        --bad: #f0908a;
        color-scheme: dark;
      }
      /* ---------- nagłówek i stopka strony (tylko strona, nie arkusz) ---------- */
      .page-head { margin: 4px 0 16px; }
      .page-toprow {
        display: flex; align-items: center; justify-content: flex-end;
        gap: 10px 16px; flex-wrap: wrap;
      }
      .home-link {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--panel); border: 1px solid var(--panel-border);
        border-radius: 999px; padding: 7px 14px;
        color: var(--accent); text-decoration: none;
        font-size: 13.5px; font-weight: 600; line-height: 1.2;
      }
      .home-link .home-arrow { font-weight: 700; }
      .home-link:hover { border-color: var(--accent); text-decoration: underline; text-underline-offset: 3px; }
      .home-link:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
      .page-title {
        font-size: clamp(25px, 4.5vw, 34px); line-height: 1.15;
        letter-spacing: -0.015em; margin: 14px 0 6px; font-weight: 800;
      }
      .page-title .ver {
        font-size: 0.36em; font-weight: 600; letter-spacing: 0;
        color: var(--ink-soft); vertical-align: super; margin-left: 4px;
        white-space: nowrap;
      }
      .page-desc { margin: 0; color: var(--ink-soft); font-size: 14.5px; max-width: 660px; }
      .page-foot {
        margin-top: 24px; padding: 16px 4px 4px;
        border-top: 1px solid var(--panel-border);
        text-align: center; color: var(--ink-soft); font-size: 13.5px;
      }
      .page-foot p { margin: 0; }
      .page-foot a { color: var(--accent); font-weight: 600; text-decoration: none; }
      .page-foot a:hover { text-decoration: underline; text-underline-offset: 3px; }
      .page-foot a:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
      body.print-view .page-head, body.print-view .page-foot { display: none; }
      .theme-head {
        display: flex; align-items: flex-start; justify-content: flex-end;
        gap: 10px 16px; flex-wrap: wrap;
      }
      .theme-switch { display: inline-flex; align-items: center; gap: 8px; flex: 0 0 auto; padding-top: 1px; }
      * { box-sizing: border-box; }
      body {
        margin: 0;
        background: var(--bg);
        color: var(--ink);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        font-size: 15px;
        line-height: 1.45;
      }
      .wrap { max-width: 1060px; margin: 0 auto; padding: 14px 12px 30px; }

      /* ---------- panel sterowania ---------- */
      .panel {
        background: var(--panel);
        border: 1px solid var(--panel-border);
        border-radius: 10px;
        padding: 16px 16px 18px;
        margin-bottom: 18px;
      }
      .panel h1 { font-size: 19px; margin: 0 0 4px; }
      .panel h2 {
        font-size: 12.5px; text-transform: uppercase; letter-spacing: .06em;
        color: var(--ink-soft); margin: 18px 0 8px; font-weight: 700;
      }
      .panel h2:first-of-type { margin-top: 4px; }
      /* nagłówek sekcji rozwijalnej („Wymagania, uwagi i podpisy"):
         cały nagłówek jest przyciskiem ze strzałką po prawej;
         strzałka obraca się po rozwinięciu sekcji */
      .panel h2 .collapse-toggle {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        width: 100%; padding: 0; margin: 0; background: none; border: 0; border-radius: 4px;
        font: inherit; color: inherit; text-transform: inherit; letter-spacing: inherit;
        text-align: left; cursor: pointer;
      }
      .panel h2 .collapse-toggle:hover { color: var(--accent); }
      .panel h2 .collapse-toggle:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
      .collapse-arrow { font-size: 15px; line-height: 1; transition: transform .15s ease; }
      .collapse-toggle[aria-expanded="true"] .collapse-arrow { transform: rotate(90deg); }
      @media (prefers-reduced-motion: reduce) { .collapse-arrow { transition: none; } }
      #wymBody[hidden] { display: none; }
      .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px 14px; }
      .grid .full { grid-column: 1 / -1; }
      @media (min-width: 720px) {
        .grid.settings { grid-template-columns: repeat(4, 1fr); }
        .grid.data { grid-template-columns: repeat(3, 1fr); }
        .grid.data .span2 { grid-column: span 2; }
      }
      label.f { display: block; font-size: 13px; font-weight: 600; }
      label.f span { display: block; margin-bottom: 4px; }
      input[type="text"], input[type="number"], input[type="date"], select, textarea {
        width: 100%; padding: 7px 9px; font: inherit; font-size: 14.5px;
        color: var(--ink); background: var(--field-bg);
        border: 1px solid var(--panel-border); border-radius: 6px;
      }
      textarea { min-height: 40px; resize: vertical; }
      input:focus, select:focus, textarea:focus { outline: 2px solid var(--accent); outline-offset: 0; border-color: var(--accent); }
      .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; align-items: center; }
      button {
        font: inherit; font-weight: 600; cursor: pointer;
        border-radius: 7px; border: 1px solid var(--panel-border);
        background: var(--panel); color: var(--ink); padding: 8px 16px;
      }
      button.primary { background: var(--accent); border-color: var(--accent); color: var(--accent-ink); }
      button:active { transform: translateY(1px); }
      .seg { display: inline-flex; border: 1px solid var(--panel-border); border-radius: 7px; overflow: hidden; }
      .seg button { border: 0; border-radius: 0; padding: 8px 12px; font-weight: 500; }
      .seg button[aria-pressed="true"] { background: var(--accent); color: var(--accent-ink); font-weight: 700; }
      .seg-label { font-size: 13px; font-weight: 600; margin-right: 2px; }
      .results {
        display: flex; flex-wrap: wrap; gap: 8px 22px; margin-top: 14px;
        padding: 10px 12px; border: 1px dashed var(--panel-border); border-radius: 8px;
        font-size: 14px;
      }
      .results .r b { font-size: 16px; }
      .results .r small { color: var(--ink-soft); display: block; font-size: 11.5px; }
      .results .trow { flex: 1 1 100%; display: flex; flex-wrap: wrap; gap: 4px 20px; align-items: baseline; }
      .results .trow + .trow { border-top: 1px solid var(--panel-border); padding-top: 8px; }
      .results .trow .tname { font-weight: 700; min-width: 215px; }
      .results .trow { flex-direction: column; align-items: stretch; flex-wrap: nowrap; }
      .results .tinfo { display: flex; flex-wrap: wrap; gap: 4px 20px; align-items: baseline; }
      .results label.mark-field { display: block; margin-top: 7px; font-size: 13px; font-weight: 600; }
      .results label.mark-field span { display: block; margin-bottom: 4px; }
      .results label.mark-field input { max-width: 520px; }
      .results label.keep-field { display: inline-flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 13px; font-weight: 600; cursor: pointer; }
      .results label.keep-field input { width: 17px; height: 17px; margin: 0; accent-color: var(--accent); cursor: pointer; }
      /* strzałki korygujące E2 / I0 przy wyniku badania: dwie małe
         strzałki góra/dół ustawione pionowo tuż za wartością */
      .results .stepper { display: inline-flex; flex-direction: column; vertical-align: middle; margin-left: 5px; gap: 1px; }
      .results .stepper button {
        min-height: 0; padding: 0 5px; font-size: 8px; line-height: 1.6; cursor: pointer;
        border: 1px solid var(--panel-border); border-radius: 3px; background: var(--field-bg); color: var(--ink);
      }
      .results .stepper button:not(:disabled):hover { border-color: var(--accent); color: var(--accent); }
      .results .stepper button:disabled { opacity: .35; cursor: default; }
      .range-msg { margin-top: 10px; font-size: 13px; font-weight: 600; color: var(--bad); }
      #id3Box { margin-top: 10px; }
      #id3Box[hidden] { display: none; }
      /* cała sekcja parametrów Id-3 (nagłówek-przycisk + pola) znika
         przy normie drogowej PN-S-02205 — dotyczy tylko normy kolejowej */
      #id3Section[hidden] { display: none; }
      #id3Section h2 { margin-top: 10px; }
      @media (min-width: 720px) { .grid.id3grid { grid-template-columns: repeat(3, 1fr); } }
      .sheet-label {
        max-width: 820px; margin: 0 auto 6px; font-size: 13px; font-weight: 600; color: var(--ink-soft);
      }
      .printbar {
        display: none; align-items: center; flex-wrap: wrap; gap: 10px 16px;
        background: var(--panel); border: 1px solid var(--panel-border); border-radius: 10px;
        padding: 12px 16px; margin-bottom: 16px; font-size: 14px;
      }
      body.print-view .panel { display: none; }
      body.print-view .printbar { display: flex; }
      body.print-view .sheet-label { display: none; }
      .pass { color: var(--ok); font-weight: 700; }
      .fail { color: var(--bad); font-weight: 700; }

      /* ---------- arkusz A4 ---------- */
      .sheet-scroll { width: 100%; }
      .sheet {
        container-type: inline-size;
        background: #fff; color: #000;
        font-family: Arial, Helvetica, sans-serif;
        width: 100%; max-width: 820px; margin: 0 auto 22px;
        box-shadow: 0 2px 14px rgba(10, 25, 40, .25);
      }
      .sheet:last-child { margin-bottom: 0; }
      .sheet-inner {
        padding: 1.35cqw 3.4cqw .8cqw;
        font-size: 1.44cqw; line-height: 1.3;
      }
      .sheet .val { color: #000; font-weight: 400; }
      .sheet table { border-collapse: collapse; width: 100%; }
      .sheet td, .sheet th { border: 1px solid #000; padding: .3cqw .7cqw; vertical-align: middle; }

      /* ---------- góra arkusza: geometria 1:1 z oryginalnego wzoru
         WZOR-TVSS (pomiary z PDF-a, udziały w szerokości treści arkusza):
         — logo po lewej (~37,5% szerokości treści), adres firmy po prawej,
           wyrównany do prawej krawędzi;
         — tytuł wyśrodkowany, czcionka zwykła (bez pogrubienia), pod nim
           wiersz „nr DzB/Kj/”;
         — wiersz „Do sprawozdania:”: etykieta 19,19%, wartość do 70,6%,
           „data zak. bad.:” wyśrodkowane 17,54%, wartość 18,97%;
         — blok danych: 7 wierszy, z których wiersz „Inwestycja” ma
           wysokość DWÓCH linii — jak w oryginale, gdzie pełna nazwa
           inwestycji zajmuje dwie linie. Lewa kolumna etykiet (20,79% w head2) to
           JEDNA komórka bez poziomych podziałów, z etykietami ułożonymi
           ciągiem w 8 liniach (po „Inwestycja:” stoi pusta linia, żeby
           kolejne etykiety trafiały w swoje wiersze). Wartości
           Zleceniodawca / Inwestycja / Wykonawca zajmują
           pełną szerokość. Od wiersza „Data pomiaru:” układ dwukolumnowy: lewe wartości
           27,60%, prawa kolumna etykiet zaczyna się na 48,39% (tekst etykiet
           od 57,52%), prawe wartości 27,77% — do prawej krawędzi arkusza.
           Prawa kolumna nagłówka jest przesunięta w prawo tak, żeby
           kratki wiersza „Miejsce badania” leżały DOKŁADNIE nad kolumnami
           A, B, C tabeli pomiarowej poniżej: treść arkusza ma 93,2cqw,
           lewa kolumna pomiarowa ma 45,1cqw, etykieta etapu 10,8cqw,
           więc kolumna A zaczyna się na 19,375cqw od lewej treści
           (= 20,79% szerokości tabeli nagłówka), a każda kolumna
           pomiarowa ma 8,575cqw (= 9,20%). Stąd w tabeli head2:
           kolumna etykiet 20,79% i trzy kratki miejsca po 9,20% —
           ich lewe/prawe granice pokrywają się z granicami kolumn
           A/B/C (i literek A/B/C w wierszu nagłówkowym etapów).
           Wiersz „Miejsce badania”: w obszarze wartości same
           wartości miejsc dla badań A, B i C — bez obrysu i bez
           napisu „miejsce”; tam trafiają miejsca wpisywane w panelu. */
      .firm { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: .65cqw; }
      .firm img { width: 34.5cqw; max-width: 360px; height: auto; display: block; }
      .firm .addr { text-align: right; font-size: 1.8cqw; line-height: 1.3; padding-top: .2cqw; }

      .title-box { border: 1px solid #000; text-align: center; }
      .title-box .t1 { font-size: 1.8cqw; font-weight: 400; padding: .55cqw 1cqw .05cqw; line-height: 1.3; }
      .title-box .t2 { font-size: 1.8cqw; font-weight: 400; padding: 0 1cqw .5cqw; line-height: 1.3; }
      .title-box .nr { border-top: 1px solid #000; font-size: 1.8cqw; padding: .28cqw; }
      .title-box .nr .val { font-weight: 400; }

      table.head1 { margin-top: 1.2cqw; table-layout: fixed; font-size: 1.8cqw; }
      table.head1 td { height: 3.42cqw; padding: .1cqw .7cqw; }
      table.head1 td.lbl { padding-left: 1.55cqw; }
      table.head1 td.lbl-r { text-align: center; }

      table.head2 { margin-top: 1.05cqw; table-layout: fixed; font-size: 1.8cqw; }
      table.head2 td { height: 2.35cqw; padding: .05cqw .7cqw; vertical-align: middle; }
      table.head2 td.stack { vertical-align: top; padding: .08cqw 0 0 1.55cqw; }
      table.head2 td.stack-r { vertical-align: top; padding: .08cqw 0 0 8.51cqw; }
      table.head2 .lab-line { height: 2.35cqw; line-height: 2.24cqw; white-space: nowrap; }
      /* komórka wartości „Inwestycja”: wysokość dwóch linii (2 × 2,35cqw),
         wyrównanie do góry, wartość łamie się na dwie linie wewnątrz
         komórki zamiast się ściskać albo wychodzić poza pole */
      table.head2 td.inw-cell { height: 4.7cqw; vertical-align: top; padding-top: 0; position: relative; }
      /* podział wierszy linią zachowany także w polu „Inwestycja":
         pozioma linia w połowie wysokości komórki (po 2,35cqw, czyli
         dokładnie na granicy pierwszej i drugiej linii pola) dzieli
         dwuwierszowe pole tak, jak linie dzielą pozostałe wiersze
         nagłówka. Każda linia tekstu ma wysokość jednego wiersza
         (2,35cqw), więc pierwsza linia wpisu leży nad linią podziału,
         a druga pod nią — jak na oryginalnym wzorze. Linia to obramowanie
         pseudoelementu (nie tło), więc drukuje się jak reszta ramek. */
      table.head2 td.inw-cell::after {
        content: ""; position: absolute; left: 0; right: 0; top: 2.35cqw;
        border-top: 1px solid #000; pointer-events: none;
      }
      table.head2 td.inw-cell .val { display: block; line-height: 2.35cqw; overflow-wrap: break-word; }
      table.head2 td.mjcell { text-align: center; }
      table.head2 .val { font-weight: 400; }
      /* wpisywane wartości w górnej części arkusza (nagłówek dziennika:
         miejsce badania, data, zleceniodawca/PORR, inwestycja, wykonawca,
         data pomiaru, obiekt, warstwa, pom. wykonał, odcinek, rodzaj mater.,
         pochodzenie, data zak. bad., nr DzB/Kj/ i do sprawozdania) —
         czcionka odrobinę mniejsza (1,6cqw zamiast 1,8cqw, ok. 1–2 px);
         etykiety pól oraz reszta arkusza bez zmian */
      table.head1 td .val,
      table.head2 td .val,
      .title-box .nr .val { font-size: 1.6cqw; }

      .meas-area { display: flex; gap: 3cqw; margin-top: .5cqw; align-items: flex-start; }
      .meas-col { flex: 1 1 0; min-width: 0; }
      /* ---------- bloki etapów: geometria 1:1 z oryginalnego wzoru
         WZOR-TVSS (jak na wydruku PDF):
         — wiersz nagłówkowy „Obc. [MPa] | A | B | C" stoi NAD ramą bloku
           etapu (poza nią, cienkie obrysy), odsunięty o szerokość komórki
           etykiety etapu — nad komórką etykiety nie ma nagłówka;
         — oznaczenie etapu to pionowa komórka boczna z DWOMA wierszami
           tekstu: w pierwszym „ETAP I:" / „ETAP II:" / „ETAP III:",
           w nowym, drugim wierszu nazwa etapu: „OBCIĄŻANIE PIERWOTNE" /
           „ODCIĄŻANIE PIERWOTNE" / „OBCIĄŻENIE WTÓRNE";
         — etap I i etap III mają grubą ramę i pogrubioną etykietę,
           etap II — cienką ramę i etykietę zwykłą, mniejszą czcionką
           (blok etapu II jest niski, a napis długi — jak w oryginale);
         — etap III NIE ma własnego wiersza nagłówkowego (w oryginale
           prawa kolumna ma jeden nagłówek, nad etapem II), a bloki
           etapu II i III stykają się bez przerwy: dolna krawędź etapu II
           to gruba górna krawędź etapu III. Blok wyników pod etapem I
           również styka się z nim bez przerwy (wspólna gruba linia). */
      .stage-head { display: flex; margin-left: 10.8cqw; }
      .stage-head span {
        flex: 1 1 0; text-align: center; font-size: 1.4cqw; font-weight: 400;
        padding: .12cqw .4cqw; border: 1px solid #000; border-bottom: 0;
      }
      .stage-head span + span { border-left: 0; }
      .stage { display: flex; margin-bottom: 0; }
      .stage-thick { border: 2.5px solid #000; }
      /* etap I (lewa kolumna) nie ma własnej dolnej krawędzi — jego dolną
         ramę stanowi górna krawędź bloku wyników poniżej. Dzięki temu
         górna linia bloku wyników biegnie jednym ciągiem przez całą jego
         szerokość, także nad tabelką C (blok jest szerszy od etapu I
         o przerwę między kolumnami i wcześniej linia nad C się urywała). */
      .meas-col:first-child .stage-thick { border-bottom: 0; }
      .stage-thin { border: 1px solid #000; border-bottom: 0; }
      .stage-label {
        flex: 0 0 10.8cqw; border-right: 1px solid #000;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
      }
      .stage-label .rot {
        writing-mode: vertical-rl; transform: rotate(180deg);
        text-align: center; line-height: 1.3; white-space: nowrap;
      }
      .stage-label .l-etap, .stage-label .l-name { display: block; }
      .stage-label .l-etap { font-size: 1.38cqw; font-weight: 700; }
      .stage-label .l-name { font-size: 1.52cqw; font-weight: 700; }
      .stage-thin .l-etap, .stage-thin .l-name { font-weight: 400; }
      .stage-thin .l-etap { font-size: 1.02cqw; }
      .stage-thin .l-name { font-size: 1.08cqw; }
      table.meas { flex: 1 1 auto; width: auto; }
      table.meas td { border: 0; border-bottom: 1px solid #000; text-align: center; padding: .06cqw .4cqw; }
      table.meas td:not(:first-child) { border-left: 1px solid #000; }
      table.meas tr:last-child td { border-bottom: 0; }
      table.meas td.load { width: 25%; }
      table.meas td.v { width: 25%; }
      table.meas td.v { font-weight: 400; }
      table.meas tr.stab td { color: #000; }
      .stage + .stage { margin-top: 0; }

      /* ---------- blok wyników: układ oryginału WZOR-TVSS ----------
         Przy każdej literze badania (A, B, C) osobna mała tabelka
         wyników — tu jedna tabela 6-kolumnowa (etykieta + wartość × 3):
         wiersz tytułowy z literą badania, pod nim wiersze s1, s2,
         Δs2-1, E1, s3, s4, Δs4-3, E2, I0 z etykietami wyrównanymi do
         prawej, dokładnie jak we wzorze. Gruba rama zewnętrzna i grube
         pionowe podziały między tabelkami, cienkie linie wewnątrz;
         górna krawędź to własna gruba rama bloku (etap I powyżej nie ma
         dolnej krawędzi — patrz .meas-col:first-child .stage-thick),
         więc linia biegnie ciągiem przez całą szerokość bloku, także
         nad tabelką C, i zamyka prawy górny róg bloku.
         Blok jest szerszy od kolumny etapu I o szerokość przerwy
         między kolumnami (3cqw): jego prawa krawędź sięga lewej
         krawędzi kolumny etapu II — tak jak we wzorze. */
      .sheet table.summary {
        border: 2.5px solid #000;
        width: calc(100% + 3cqw); table-layout: fixed;
        font-size: 1.12cqw; line-height: 1.3;
      }
      .sheet .summary td {
        border: 0; border-bottom: 1px solid #000; padding: .1cqw .32cqw;
        font-size: 1.12cqw; line-height: 1.3; white-space: nowrap; overflow: hidden;
      }
      .sheet .summary tr:last-child td { border-bottom: 0; }
      .sheet .summary .sum-lab { text-align: right; }
      /* wartości wyników względem etykiet (1,38cqw wobec 1,12cqw
         etykiet — wartości zmniejszone o 1 pkt względem wcześniejszych
         1,62cqw). Wysokość wierszy jak w oryginale WZOR-TVSS: na wzorze
         wiersze wyników mają ten sam rozstaw co wiersze odczytów etapu I
         (~11,15 pt przy piśmie ~11 pt, blok wyników 10 wierszy ≈ 111 pt),
         więc padding pionowy komórek to tylko .1cqw — wiersz wyników
         (≈1,99cqw) jest równy wierszowi pomiarowemu, a cały blok ma
         skalę oryginalnego druku; czcionki wartości i etykiet bez zmian */
      .sheet .summary .sum-val { text-align: center; border-left: 1px solid #000; font-size: 1.38cqw; }
      .sheet .summary td.sep { border-left: 2.5px solid #000; }
      .sheet .summary .sum-head-row td { text-align: center; font-size: 1.2cqw; }
      /* wartości miejsca badania U GÓRY arkusza — w nagłówkowym
         wierszu „Miejsce badania”, po jednej dla badań A, B i C,
         w obszarze wartości tego wiersza. Na arkuszu pojawia się
         SAMA wpisana wartość: bez obrysu prostokącika i bez napisu
         „miejsce” (napis „miejsce” jest tylko w panelu na stronie,
         jako etykieta okienka w sekcji wyników). */
      table.head2 td.mjcell { padding: .18cqw .35cqw; text-align: center; }
      table.head2 td.mjcell .val { display: block; min-height: 1.3cqw; overflow-wrap: break-word; }
      table.tail { margin-top: .5cqw; }
      table.tail td { vertical-align: top; }
      .uwagi-cell { height: 2cqw; }
      .req-line .val { font-weight: 400; }
      .req-blank { display: inline-block; min-width: 5.5cqw; border-bottom: 1px dotted #666; }
      table.notes { margin-top: 0; border-top: 0; }
      table.notes td { border-top: 0; font-size: 1.3cqw; line-height: 1.35; width: 50%; }
      table.sign { margin-top: 0; border-top: 0; }
      table.sign td { border-top: 0; width: 50%; text-align: center; }
      table.sign .cap { font-size: 1.4cqw; padding-bottom: .2cqw; }
      table.sign .sig { height: 2.35cqw; font-size: 1.62cqw; }
      .doc-foot {
        display: flex; justify-content: space-between; margin-top: .5cqw;
        font-size: 1.24cqw;
      }
      .doc-foot .mid { font-weight: 600; letter-spacing: .04em; }
      .preserve { white-space: pre-line; }

      /* wpisywane wartości i wyniki na arkuszu — normalna waga czcionki (400),
         bez żadnego pogrubienia, tak jak zwykły tekst */
      .sheet span.val,
      .sheet td.val,
      .sheet td .val,
      .sheet .summary .sum-val.val,
      .sheet table.meas td.v.val,
      .sheet table.head1 td .val,
      .sheet table.head2 td .val,
      .sheet .title-box .nr .val,
      .sheet .req-line .val,
      .sheet table.sign td.sig .val {
        font-weight: 400;
      }

      /* ---------- edycja wartości bezpośrednio na arkuszu ----------
         Każda wartość na arkuszu jest contenteditable: na ekranie po
         najechaniu widać delikatne jasne tło, a po kliknięciu (fokus)
         przerywane podkreślenie — bez ramek pól. Na wydruku edycja jest
         niewidoczna: czysty czarny tekst jak reszta arkusza. */
      .sheet [contenteditable="true"] { cursor: text; border-radius: 2px; }
      .sheet span[contenteditable="true"] { display: inline-block; min-width: 2.2cqw; }
      .sheet td.sum-val[contenteditable="true"] { min-width: 2.2cqw; }
      .sheet td[contenteditable="true"] { min-width: 0; }
      .sheet [contenteditable="true"]:hover { background: #fff3b0; }
      .sheet [contenteditable="true"]:focus { background: #ffec8a; outline: 1px dashed #0277bd; outline-offset: -1px; }
      body.print-view .sheet [contenteditable="true"]:hover { background: #fff3b0; }
      body.print-view .sheet [contenteditable="true"]:focus { background: #ffec8a; }

      @page { size: A4 portrait; margin: 8mm; }
      @media print {
        .sheet [contenteditable="true"] { background: transparent !important; outline: none !important; box-shadow: none !important; cursor: auto; }
        body { background: #fff; }
        .panel, .noprint, .printbar, .sheet-label, .page-head, .page-foot { display: none !important; }
        .wrap { max-width: none; padding: 0; }
        .sheet { box-shadow: none; max-width: none; width: 100%; margin: 0; break-after: page; page-break-after: always; }
        .sheet .val, .sheet .sum-val, .sheet table.meas td.v { font-weight: 400; }
        .sheet:last-child { break-after: auto; page-break-after: auto; }
      }
    </style>
  </head>
  <body>
    <div class="wrap">

      <!-- ================= NAGŁÓWEK STRONY (poza arkuszem, nie drukuje się) ================= -->
      <header class="page-head">
        <div class="page-toprow">
          <a class="home-link" href="https://wyniki.lk104.pl"><span class="home-arrow" aria-hidden="true">←</span> Strona główna</a>
        </div>
        <h1 class="page-title">VSSPRO<span class="ver">v 2.17</span></h1>
        <p class="page-desc">Dziennik badania modułu odkształcenia płytą statyczną VSS wg Id-3 / PN-S-02205:1998 — wypełnij dane, wygeneruj odczyty i wydrukuj gotowy arkusz A4.</p>
      </header>

      <!-- ================= PANEL ================= -->
      <section class="panel" aria-label="Ustawienia generatora">
        <div class="theme-head">
          <div class="theme-switch">
            <span class="seg-label" id="themeLabel">Motyw strony:</span>
            <div class="seg" role="group" aria-labelledby="themeLabel">
              <button type="button" id="btnThemeLight" aria-pressed="true">Jasna</button>
              <button type="button" id="btnThemeDark" aria-pressed="false">Ciemna</button>
            </div>
          </div>
        </div>

        <h2>Ustawienia wstępne badania</h2>
        <div class="grid settings">
          <label class="f"><span>Norma obliczeń</span>
            <select id="inNorm">
              <option value="id3" selected>Id-3 (kolejowa)</option>
              <option value="pn">PN-S-02205 (drogowa)</option>
            </select>
          </label>
          <label class="f"><span>Rodzaj podłoża / warstwy</span>
            <select id="inPreset"></select>
          </label>
          <label class="f"><span>Rodzaj gruntu</span>
            <select id="inSoil"></select>
          </label>
          <label class="f"><span>Maks. ciśnienie pompowania [MPa]</span>
            <select id="inMaxP"></select>
          </label>
          <label class="f"><span>E2 od [MPa]</span>
            <input type="number" id="inE2from" value="80" min="20" max="200" step="0.5" inputmode="decimal" />
          </label>
          <label class="f"><span>E2 do [MPa]</span>
            <input type="number" id="inE2to" value="100" min="20" max="200" step="0.5" inputmode="decimal" />
          </label>
          <label class="f"><span>I0 od</span>
            <input type="number" id="inI0from" value="1.7" min="1.00" max="3.00" step="0.05" inputmode="decimal" />
          </label>
          <label class="f"><span>I0 do</span>
            <input type="number" id="inI0to" value="2.2" min="1.00" max="3.00" step="0.05" inputmode="decimal" />
          </label>
          <label class="f"><span>Liczba badań</span>
            <select id="inCount">
              <option value="1">1</option>
              <option value="2" selected>2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
            </select>
          </label>
        </div>

        <h2>Odcinek i rozstaw badań</h2>
        <div class="grid settings">
          <label class="f"><span>Początek odcinka</span>
            <input type="text" id="inKmStart" inputmode="text" autocomplete="off" />
          </label>
          <label class="f"><span>Koniec odcinka</span>
            <input type="text" id="inKmEnd" inputmode="text" autocomplete="off" />
          </label>
        </div>
        <div class="actions" style="margin-top:10px;">
          <button type="button" id="btnKmDistribute">Rozstaw automatycznie</button>
        </div>
        <div class="range-msg" id="kmMsg" hidden></div>
        <!-- parametry Id-3: sekcja ZWIJANA (jak „Wymagania, uwagi
             i podpisy”) — nagłówek jest przyciskiem rozwijania/zwijania
             jednym kliknięciem; domyślnie zwinięta. Cała sekcja jest
             schowana (hidden na #id3Section, sterowane w applySuggestion),
             gdy wybrana jest norma drogowa PN-S-02205, bo parametry
             dotyczą tylko normy kolejowej Id-3; po przełączeniu na Id-3
             sekcja wraca i da się ją rozwinąć. Zwijanie i ukrywanie
             tylko przełączają atrybut hidden — wartości pól vmax, T
             i rodzaju linii zostają bez zmian. -->
        <div id="id3Section">
        <h2><button type="button" class="collapse-toggle" id="btnToggleId3" aria-expanded="false" aria-controls="id3Box"><span>Parametry Id-3</span><span class="collapse-arrow" aria-hidden="true">▸</span></button></h2>
        <div class="grid id3grid" id="id3Box" hidden>
          <label class="f"><span>Id-3: prędkość vmax [km/h]</span>
            <select id="inVmax">
              <option value="0">≤ 80</option>
              <option value="1">80–120</option>
              <option value="2" selected>120–160</option>
              <option value="3">160–200</option>
              <option value="4">200–250</option>
            </select>
          </label>
          <label class="f"><span>Id-3: natężenie przewozów T [Tg/rok]</span>
            <select id="inT">
              <option value="0">≥ 25</option>
              <option value="1" selected>10–25</option>
              <option value="2">3–10</option>
              <option value="3">&lt; 3</option>
            </select>
          </label>
          <label class="f"><span>Id-3: rodzaj linii</span>
            <select id="inLinia">
              <option value="nowa" selected>nowo budowana</option>
              <option value="ekspl">eksploatowana</option>
            </select>
          </label>
        </div>
        </div>
        <div class="range-msg" id="rangeMsg" hidden></div>

        <div class="results" id="resultsBox" aria-live="polite"></div>

        <div class="actions">
          <button type="button" class="primary" id="btnRegen">Generuj nowe odczyty</button>
          <button type="button" id="btnClearTests">Zeruj wartości badań</button>
          <button type="button" class="primary" id="btnPrint">Drukuj / Zapisz PDF</button>
        </div>

        <h2>Dane nagłówkowe dziennika</h2>
        <div class="grid data">
          <label class="f"><span>Nr DzB/Kj/</span><input type="text" id="f_nr" data-bind="p_nr" /></label>
          <label class="f"><span>Do sprawozdania</span><input type="text" id="f_spraw" data-bind="p_spraw" /></label>
          <label class="f"><span>Data zak. bad.</span><input type="date" id="f_datazak" data-bind="p_datazak" /></label>
          <label class="f span2"><span>Zleceniodawca</span><input type="text" id="f_zlec" data-bind="p_zlec" value="PORR" /></label>
          <label class="f"><span>Wykonawca</span><input type="text" id="f_wyk" data-bind="p_wyk" /></label>
          <label class="f span2"><span>Inwestycja</span><input type="text" id="f_inw" data-bind="p_inw" value="LK104" /></label>
          <label class="f"><span>Data pomiaru</span><input type="date" id="f_data" data-bind="p_data" /></label>
          <label class="f"><span>Pom. wykonał</span><input type="text" id="f_pomwyk" data-bind="p_pomwyk" /></label>
          <label class="f"><span>Obiekt</span><input type="text" id="f_obiekt" data-bind="p_obiekt" /></label>
          <label class="f"><span>Odcinek</span><input type="text" id="f_odcinek" data-bind="p_odcinek" /></label>
          <label class="f"><span>Warstwa</span><input type="text" id="f_warstwa" data-bind="p_warstwa" /></label>
          <label class="f"><span>Rodzaj mater.</span><input type="text" id="f_rodzaj" data-bind="p_rodzaj" /></label>
          <label class="f"><span>Pochodzenie</span><input type="text" id="f_pochodz" data-bind="p_pochodz" /></label>
        </div>

        <h2><button type="button" class="collapse-toggle" id="btnToggleWym" aria-expanded="false" aria-controls="wymBody"><span>Wymagania, uwagi i podpisy</span><span class="collapse-arrow" aria-hidden="true">▸</span></button></h2>
        <div id="wymBody" hidden>
        <div class="grid data">
          <label class="f"><span>Wymaganie E1 ≥ [MPa]</span><input type="text" id="f_wymE1" data-bind="p_wymE1" inputmode="decimal" /></label>
          <label class="f"><span>Wymaganie E2 ≥ [MPa]</span><input type="text" id="f_wymE2" data-bind="p_wymE2" inputmode="decimal" /></label>
          <label class="f"><span>Wymaganie Io ≤</span><input type="text" id="f_wymIo" data-bind="p_wymIo" inputmode="decimal" /></label>
          <label class="f span2"><span>Dodatkowe informacje (po wymaganiach)</span><input type="text" id="f_dod" data-bind="p_dod" /></label>
          <label class="f"><span>Wykonał (podpis)</span><input type="text" id="f_wykonal" data-bind="p_wykonal" /></label>
          <label class="f full"><span>Uwagi</span><textarea id="f_uwagi" data-bind="p_uwagi" rows="2"></textarea></label>
          <label class="f"><span>Obecny przy badaniu (podpis)</span><input type="text" id="f_obecny" data-bind="p_obecny" /></label>
        </div>
        </div>
        <div class="actions">
          <button type="button" id="btnClearData">Zeruj dane</button>
        </div>
      </section>

      <div class="printbar" role="region" aria-label="Podgląd wydruku">
        <span><strong>Podgląd wydruku</strong> — widoczne są tylko arkusze z dziennikami, każdy na osobnej stronie A4. Aby wydrukować albo zapisać PDF, naciśnij Ctrl+P i wybierz drukarkę lub „Zapisz jako PDF” (układ pionowy A4).</span>
        <button type="button" id="btnExitPrint">Wróć do ustawień</button>
      </div>

      <!-- ================= ARKUSZE ================= -->
      <div class="sheet-scroll" id="sheetsWrap">
        <div class="sheet" id="sheet">
        <div class="sheet-inner">
          <div class="firm">
            <img src="data:image/jpeg;base64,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yoA+rdD0210XSbaxtrZLdI41TykGBwOtWkjltWJXMgY9PSvOT+0n8LPOEp8b6XuxjHnf/WqSP9o74ZqHkHjTTpFPP+t/+tQB352Q3BnmlK548s9KntpTLk4yvY15sn7RvwxvnC/8JVp7nPGXrtdB8Q6X4pgF3o1/Fd2y8EwnIoA28nPSjNJnI6U3BzQApkAOKfTBGM5NPoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACmvjac9KdUcyF0I7UAQXMRaNPLOADyRXK/Fj4iWHwu8E33iK9dFjt0I3E45xXWefHbW0jOdscSlmJ7CvyV/4KgftWS6nq8vgXw/e50yVP3wQ/wAXegD41/ag+NN/8bPiXqt3PdGSximY26k5AHtXj9o26TZMfkA6Gqx+Uj+8OpqWRhKme9AASHuNpPyA/pSThRNtX7maYqleo4prEdhgUAXnl+wXUM0JwwGcir0/ivV70RrNeS+Sp+VSxArCJJp7zM6hSeB0oA1LvW72SYbLmTbjs5p0XirWEjZEu5do4OGNZAkZRgHiljneJWCnhutAG5B4r1uBFli1CXIOdoY5Ffp1/wAEuv2q0EUnhDXLrz9Qu5gsAd+fwFflTFK0LZU4NdN8M/iBqHwx8b6Z4l0yQx3tlJ5iMKAP6fBIpfbnDelEmccV4N+yP8eLb47fC7StTkuVl1tola5556V7obtRciHBJx1oAkjyetSVWjuDNMyLxt61ZoAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAopM0tABRRRQAUUUUAFFFFABRRRQAUyQt0XrT6xvF3iiz8G6DdatfuI7a3UsxJoA8C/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8Ett/wDEUXFY/HonPXmkxX7Df8KL+G3/AET7wr/4Jbb/AOIo/wCFF/Db/on3hX/wS23/AMRRcLH484oxX7Df8KL+G3/RPvCv/gltv/iKP+FF/Db/AKJ94V/8Ett/8RRcLH484oxX7Df8KL+G3/RPvCv/AIJbb/4ij/hRfw2/6J94V/8ABLbf/EUXCx+PaLuYCmglJGUV+ww+Bnw3B4+H3hYf9wW2/wDiKP8AhRfw2Jz/AMK98K59f7Ftv/iKLhY/JDwh4mn8Ka/BdwytbuGHzocGv1Y+AfxHh+IHhRQh3S2cMXmN3Jbd1/75NazfAn4ascn4eeFCfU6Jbf8AxFdLofhbRfDEckejaRYaTHIAHSxtkhDYzjIUDOMnH1NK4WNSiiikMKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAP/2Q==" alt="EKO-TECHLAB" />
            <div class="addr">
              EKO-TECHLAB Polska Sp. z o.o.<br />
              ul. Przemysłowa 1, 66-300 Międzyrzecz<br />
              NIP 5961767277&nbsp;&nbsp;Regon 527158569<br />
              biuro@eko-techlab.pl
            </div>
          </div>

          <div class="title-box">
            <div class="t1">DZIENNIK BADANIA MODUŁU ODKSZTAŁCENIA ORAZ WSKAŹNIKA ODKSZTAŁCENIA</div>
            <div class="t2">PRZEZ OBCIĄŻENIE PŁYTĄ VSS WG Id3&nbsp;&nbsp;/&nbsp;&nbsp;PN-S-02205:1998</div>
            <div class="nr">nr DzB/Kj/ <span class="val" id="p_nr"></span></div>
          </div>

          <table class="head1">
            <colgroup>
              <col style="width:19.19%" /><col style="width:44.30%" /><col style="width:17.54%" /><col style="width:18.97%" />
            </colgroup>
            <tr>
              <td class="lbl">Do sprawozdania:</td>
              <td><span class="val" id="p_spraw"></span></td>
              <td class="lbl-r">data zak. bad.:</td>
              <td><span class="val" id="p_datazak"></span></td>
            </tr>
          </table>

          <table class="head2">
            <colgroup>
              <col style="width:20.79%" /><col style="width:9.20%" /><col style="width:9.20%" /><col style="width:9.20%" /><col style="width:9.13%" /><col style="width:14.71%" /><col style="width:27.77%" />
            </colgroup>
            <tr>
              <td class="stack" rowspan="7">
                <div class="lab-line">Zleceniodawca:</div>
                <div class="lab-line">Inwestycja:</div>
                <div class="lab-line" aria-hidden="true">&nbsp;</div>
                <div class="lab-line">Wykonawca:</div>
                <div class="lab-line">Data pomiaru:</div>
                <div class="lab-line">Obiekt:</div>
                <div class="lab-line">Warstwa:</div>
                <div class="lab-line">Miejsce badania:</div>
              </td>
              <td colspan="6"><span class="val" id="p_zlec"></span></td>
            </tr>
            <tr>
              <td colspan="6" class="inw-cell"><span class="val" id="p_inw"></span></td>
            </tr>
            <tr>
              <td colspan="6"><span class="val" id="p_wyk"></span></td>
            </tr>
            <tr>
              <td colspan="3"><span class="val" id="p_data"></span></td>
              <td class="stack-r" rowspan="4" colspan="2">
                <div class="lab-line">Pom. wykonał:</div>
                <div class="lab-line">Odcinek:</div>
                <div class="lab-line">Rodzaj mater.:</div>
                <div class="lab-line">Pochodzenie:</div>
              </td>
              <td><span class="val" id="p_pomwyk"></span></td>
            </tr>
            <tr>
              <td colspan="3"><span class="val" id="p_obiekt"></span></td>
              <td><span class="val" id="p_odcinek"></span></td>
            </tr>
            <tr>
              <td colspan="3"><span class="val" id="p_warstwa"></span></td>
              <td><span class="val" id="p_rodzaj"></span></td>
            </tr>
            <tr>
              <td class="mjcell"><span class="val" id="mj_0"></span></td>
              <td class="mjcell"><span class="val" id="mj_1"></span></td>
              <td class="mjcell"><span class="val" id="mj_2"></span></td>
              <td><span class="val" id="p_pochodz"></span></td>
            </tr>
          </table>

          <div class="meas-area">
            <div class="meas-col">
              <div class="stage-head"><span>Obc. [MPa]</span><span>A</span><span>B</span><span>C</span></div>
              <div class="stage stage-thick">
                <div class="stage-label"><span class="rot"><span class="l-etap">ETAP I:</span><span class="l-name">OBCIĄŻANIE PIERWOTNE</span></span></div>
                <table class="meas">
                  <tbody id="tbStage1"></tbody>
                </table>
              </div>

              <!-- blok wyników jak w oryginale WZOR-TVSS: bez wspólnego
                   nagłówka — przy każdej literze badania (A, B, C) osobna
                   mała tabelka: litera w wierszu tytułowym, pod nią
                   wiersze s1, s2, Δs2-1, E1, s3, s4, Δs4-3, E2, I0
                   (etykieta + wartość). Komórki wartości zachowują
                   dotychczasowe identyfikatory r_*_<kolumna>, więc
                   wypełnianie i edycja na arkuszu działają jak dotąd. -->
              <table class="summary">
                <colgroup>
                  <col style="width:18.8%" /><col style="width:14.5%" />
                  <col style="width:18.8%" /><col style="width:14.5%" />
                  <col style="width:18.8%" /><col style="width:14.6%" />
                </colgroup>
                <tr class="sum-head-row">
                  <td colspan="2">A</td>
                  <td colspan="2" class="sep">B</td>
                  <td colspan="2" class="sep">C</td>
                </tr>
                <tr>
                  <td class="sum-lab">s1 =</td><td class="sum-val val" id="r_s1_0"></td>
                  <td class="sum-lab sep">s1 =</td><td class="sum-val val" id="r_s1_1"></td>
                  <td class="sum-lab sep">s1 =</td><td class="sum-val val" id="r_s1_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">s2 =</td><td class="sum-val val" id="r_s2_0"></td>
                  <td class="sum-lab sep">s2 =</td><td class="sum-val val" id="r_s2_1"></td>
                  <td class="sum-lab sep">s2 =</td><td class="sum-val val" id="r_s2_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">Δs2-1 =</td><td class="sum-val val" id="r_ds21_0"></td>
                  <td class="sum-lab sep">Δs2-1 =</td><td class="sum-val val" id="r_ds21_1"></td>
                  <td class="sum-lab sep">Δs2-1 =</td><td class="sum-val val" id="r_ds21_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">E1 [MPa] =</td><td class="sum-val val" id="r_e1_0"></td>
                  <td class="sum-lab sep">E1 [MPa] =</td><td class="sum-val val" id="r_e1_1"></td>
                  <td class="sum-lab sep">E1 [MPa] =</td><td class="sum-val val" id="r_e1_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">s3 =</td><td class="sum-val val" id="r_s3_0"></td>
                  <td class="sum-lab sep">s3 =</td><td class="sum-val val" id="r_s3_1"></td>
                  <td class="sum-lab sep">s3 =</td><td class="sum-val val" id="r_s3_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">s4 =</td><td class="sum-val val" id="r_s4_0"></td>
                  <td class="sum-lab sep">s4 =</td><td class="sum-val val" id="r_s4_1"></td>
                  <td class="sum-lab sep">s4 =</td><td class="sum-val val" id="r_s4_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">Δs4-3 =</td><td class="sum-val val" id="r_ds43_0"></td>
                  <td class="sum-lab sep">Δs4-3 =</td><td class="sum-val val" id="r_ds43_1"></td>
                  <td class="sum-lab sep">Δs4-3 =</td><td class="sum-val val" id="r_ds43_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">E2 [MPa] =</td><td class="sum-val val" id="r_e2_0"></td>
                  <td class="sum-lab sep">E2 [MPa] =</td><td class="sum-val val" id="r_e2_1"></td>
                  <td class="sum-lab sep">E2 [MPa] =</td><td class="sum-val val" id="r_e2_2"></td>
                </tr>
                <tr>
                  <td class="sum-lab">I0 [MPa] =</td><td class="sum-val val" id="r_i0_0"></td>
                  <td class="sum-lab sep">I0 [MPa] =</td><td class="sum-val val" id="r_i0_1"></td>
                  <td class="sum-lab sep">I0 [MPa] =</td><td class="sum-val val" id="r_i0_2"></td>
                </tr>
              </table>
            </div>

            <div class="meas-col">
              <div class="stage-head"><span>Obc. [MPa]</span><span>A</span><span>B</span><span>C</span></div>
              <div class="stage stage-thin">
                <div class="stage-label"><span class="rot"><span class="l-etap">ETAP II:</span><span class="l-name">ODCIĄŻANIE PIERWOTNE</span></span></div>
                <table class="meas">
                  <tbody id="tbStage2"></tbody>
                </table>
              </div>
              <div class="stage stage-thick">
                <div class="stage-label"><span class="rot"><span class="l-etap">ETAP III:</span><span class="l-name">OBCIĄŻENIE WTÓRNE</span></span></div>
                <table class="meas">
                  <tbody id="tbStage3"></tbody>
                </table>
              </div>
            </div>
          </div>

          <table class="tail">
            <tr>
              <td class="req-line">Dodatkowe informacje: Wymagania E1≥ <span class="val" id="p_wymE1"></span> , E2≥ <span class="val" id="p_wymE2"></span> , Io≤ <span class="val" id="p_wymIo"></span> : <span class="val" id="p_dod"></span></td>
            </tr>
            <tr>
              <td class="uwagi-cell">Uwagi: <span class="val preserve" id="p_uwagi"></span></td>
            </tr>
          </table>
          <table class="notes">
            <tr>
              <td>Id3: końcowe obciążenie:<br />
                podłoża, nasypy 0,25MPa (0,05-0,15; 22,5/Δ);<br />
                podłoże ulepsz., nasypy ulepsz. 0,35MPa (0,10-0,25; 33,75/Δ);<br />
                sztywne wzmocnienie 0,45 Mpa (0,15-0,30; 33,75/Δ)</td>
              <td>PN-S-02205: końcowe obciążenie:<br />
                podłoża, nasypy 0,25MPa (0,05-0,15; 22,5/Δ);<br />
                podłoże ulepszone 0,35MPa (0,15-0,25; 22,5/Δ);<br />
                sztywne wzmocnienie 0,45 Mpa (0,25-0,35; 22,5/Δ)</td>
            </tr>
          </table>
          <table class="sign">
            <tr>
              <td class="cap">Wykonał:</td>
              <td class="cap">Obecny przy badaniu:</td>
            </tr>
            <tr>
              <td class="sig"><span class="val" id="p_wykonal"></span></td>
              <td class="sig"><span class="val" id="p_obecny"></span></td>
            </tr>
          </table>

          <div class="doc-foot">
            <span>DzB-ETL/TVSS/VER.A1</span>
            <span class="mid">KONIEC DZIENNIKA BADAŃ</span>
            <span id="pageno">strona 1 z 1</span>
          </div>
        </div>
        </div>
      </div>

      <!-- ================= STOPKA STRONY (poza arkuszem, nie drukuje się) ================= -->
      <footer class="page-foot">
        <p>© <a href="https://www.sp9pln.pl">Michał Majerczyk</a></p>
      </footer>
    </div>

    <script>
      "use strict";
      /* ===== dane norm: zakres obliczeń i współczynnik E = k/Δs =====
         lo/hi = zakres obliczeniowy E1/E2; pump = docelowe ciśnienie
         pompowania (końcowe obciążenie etapu) ustawiane automatycznie
         przez applyPressureForNorm. Wartości pump pochodzą z tabel norm
         przywołanych na dole arkusza („końcowe obciążenie”) i są WYŻSZE
         od górnych granic zakresów obliczeniowych hi — pompujemy do
         ciśnienia końcowego normy, a E1/E2 liczymy w zakresie lo–hi:
           Id-3:        podłoża, nasypy 0,25 (zakres 0,05–0,15);
                        podłoże ulepsz., nasypy ulepsz. 0,35 (0,10–0,25);
                        sztywne wzmocnienie 0,45 (0,15–0,30) MPa;
           PN-S-02205:  podłoża, nasypy 0,25 (zakres 0,05–0,15);
                        podłoże ulepszone 0,35 (0,15–0,25);
                        sztywne wzmocnienie 0,45 (0,25–0,35) MPa. */
      var PRESETS = {
        id3: { label: "Id3", items: [
          { name: "Podłoże, nasypy", lo: 0.05, hi: 0.15, k: 22.5, pump: 0.25 },
          { name: "Podłoże ulepszone, nasypy ulepszone", lo: 0.10, hi: 0.25, k: 33.75, pump: 0.35 },
          { name: "Sztywne wzmocnienie", lo: 0.15, hi: 0.30, k: 33.75, pump: 0.45 }
        ]},
        pn: { label: "PN-S-02205:1998", items: [
          { name: "Podłoże, nasypy", lo: 0.05, hi: 0.15, k: 22.5, pump: 0.25 },
          { name: "Podłoże ulepszone", lo: 0.15, hi: 0.25, k: 22.5, pump: 0.35 },
          { name: "Sztywne wzmocnienie", lo: 0.25, hi: 0.35, k: 22.5, pump: 0.45 }
        ]}
      };

      function mulberry32(a) {
        return function () {
          a |= 0; a = (a + 0x6D2B79F5) | 0;
          var t = Math.imul(a ^ (a >>> 15), 1 | a);
          t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
          return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
        };
      }
      function fmt(x, dec) { return x.toFixed(dec).replace(".", ","); }
      function fmtLoad(p) { return fmt(p, 2); }
      function parseNum(str, fallback) {
        var v = parseFloat(String(str).replace(",", "."));
        return isFinite(v) ? v : fallback;
      }
      /* rozkład sumy (w setnych mm) na całkowite części wg wag — metoda największych reszt */
      function distribute(total, weights, minEach) {
        var n = weights.length, out = new Array(n), i;
        var sumW = 0; for (i = 0; i < n; i++) sumW += weights[i];
        var raw = weights.map(function (w) { return total * w / sumW; });
        var base = raw.map(function (r) { return Math.max(minEach, Math.floor(r)); });
        var sum = 0; for (i = 0; i < n; i++) sum += base[i];
        var diff = total - sum, guard = 0;
        while (diff !== 0 && guard++ < 500) {
          if (diff > 0) {
            var bi = 0, bv = -1;
            for (i = 0; i < n; i++) { var rem = raw[i] - Math.floor(raw[i]); if (rem > bv) { bv = rem; bi = i; } }
            base[bi]++; diff--;
          } else {
            var wi = -1, wv = 1e9;
            for (i = 0; i < n; i++) { if (base[i] > minEach && base[i] < wv) { wv = base[i]; wi = i; } }
            if (wi < 0) break;
            base[wi]--; diff++;
          }
        }
        return base;
      }

      var seed = (Date.now() % 2147483647) || 12345;

      function generate(forSeed, E2t, I0t) {
        var normKey = document.getElementById("inNorm").value;
        var basePreset = PRESETS[normKey].items[Number(document.getElementById("inPreset").value) || 0];
        /* maks. ciśnienie pompowania z panelu — ustawiane AUTOMATYCZNIE
           przez normę i rodzaj podłoża/warstwy (pole pump w PRESETS dla
           danej normy i podłoża, patrz applyPressureForNorm),
           zmienialne ręcznie do kolejnej zmiany normy lub podłoża.
           Zakres obliczeń E nie może wykraczać poza
           maks. ciśnienie: gdy zakres normy jest wyższy, bierzemy najwyższy
           przedział poniżej maks. — górna granica = maks. ciśnienie, dolna
           = górna − 0,10 MPa (nie mniej niż 0,05 MPa); współczynnik wzoru
           E = k/Δs dla normy i rodzaju warstwy zostaje bez zmian. */
        var maxP = parseNum(document.getElementById("inMaxP").value, 0.25);
        maxP = Math.round(Math.min(0.50, Math.max(0.15, maxP)) * 20) / 20;
        var effLo = basePreset.lo, effHi = basePreset.hi, rangeClamped = false;
        if (effHi > maxP) {
          effHi = maxP;
          effLo = Math.max(0.05, Math.round((effHi - 0.10) * 100) / 100);
          rangeClamped = true;
        }
        var preset = { name: basePreset.name, lo: effLo, hi: effHi, k: basePreset.k };
        E2t = Math.min(200, Math.max(20, E2t));
        I0t = Math.min(3.0, Math.max(1.0, I0t));
        var E1t = E2t / I0t;
        var k = preset.k, lo = preset.lo, hi = preset.hi;
        var rnd = mulberry32(forSeed);
        var i, j;

        var D21 = Math.max(6, Math.round(100 * k / E1t));   /* Δs dla E1, w 0,01 mm */
        var D43 = Math.max(4, Math.round(100 * k / E2t));   /* Δs dla E2, w 0,01 mm */

        /* ---- ETAP I: obciążanie pierwotne 0,00 – maks. ciśnienie ---- */
        var nSteps1 = Math.round(maxP / 0.05);
        var loads1 = []; for (i = 0; i <= nSteps1; i++) loads1.push(i * 0.05);
        var inc1 = new Array(nSteps1).fill(0);
        var rIdx1 = [];
        var loH = Math.round(lo * 100), hiH = Math.round(hi * 100);
        for (i = 1; i <= nSteps1; i++) { var lp1 = Math.round(loads1[i] * 100); if (lp1 > loH && lp1 <= hiH) rIdx1.push(i); }
        var w1 = rIdx1.map(function (_, jj) { return 1 + (rIdx1.length - 1 - jj) * 0.05 + rnd() * 0.15; });
        var dRange1 = distribute(D21, w1, 5);
        rIdx1.forEach(function (idx, jj) { inc1[idx - 1] = dRange1[jj]; });
        var avg1 = D21 / rIdx1.length;
        var firstR = rIdx1[0], lastR = rIdx1[rIdx1.length - 1];
        for (i = 1; i < firstR; i++) inc1[i - 1] = Math.max(8, Math.round(avg1 * (1.02 + 0.13 * (firstR - i) + rnd() * 0.22)));
        for (i = lastR + 1; i <= nSteps1; i++) inc1[i - 1] = Math.max(8, Math.round(avg1 * (0.94 - 0.03 * (i - lastR) + rnd() * 0.18)));
        var s1arr = [0];
        for (i = 0; i < nSteps1; i++) s1arr.push(s1arr[i] + inc1[i]);
        /* drugie odczyty (po odczekaniu 2 min / po ustabilizowaniu, wiersze „-”):
           przyrost stabilizacji +0,01 lub +0,02 mm. Przyrost na dolnej i górnej
           granicy zakresu obliczeń jest WYRÓWNANY, żeby różnica drugich odczytów
           na granicach zakresu była dokładnie D21 — bo to z drugich odczytów
           liczone są s1, s2, a więc Δs, E1, E2 i I0. */
        var off1 = s1arr.map(function (v, idx) { return idx === 0 ? 0 : 1 + (rnd() < 0.45 ? 1 : 0); });
        var loI1 = Math.round(lo * 20), hiI1 = Math.round(hi * 20);
        if (loI1 >= 1 && hiI1 < off1.length) off1[hiI1] = off1[loI1];
        var stab1 = s1arr.map(function (v, idx) { return idx === 0 ? null : v + off1[idx]; });

        /* ---- ETAP II: odciążanie pierwotne ---- */
        var sMaxStab = stab1[nSteps1];
        var R = Math.round(D21 * (0.55 + rnd() * 0.2));
        R = Math.max(15, Math.min(R, sMaxStab - 12));
        /* stopnie odciążania: STAŁE, jak w oryginale druku — etap II
           ZAWSZE zaczyna się od 0,35 MPa, niezależnie od wybranego maks.
           ciśnienia pompowania i końcowego obciążenia etapu I (decyzja
           Michała z 22 grudnia 2026 r., nadpisująca wcześniejszą zasadę
           startu od rzeczywistego końca etapu I; także przy maks. 0,25 MPa
           odciążanie pokazuje stopnie od 0,35). Dalej stopnie schodzą
           co 0,10 MPa: 0,35 / 0,25 / 0,15 / 0,05 / 0,00. */
        var loads2 = [0.35, 0.25, 0.15, 0.05, 0];
        /* wartości początkowe etapu II są PRZEPISANE z końca etapu I:
           pierwszy wiersz (przy 0,35 MPa) dostaje ostatni odczyt
           etapu I przy maks. ciśnieniu (uStart) oraz jego odczyt po
           stabilizacji z wiersza „-” (uStartStab) — stoją one na
           początku tablic u / ustab; spadki odciążania rozkładane są
           dopiero na kolejne stopnie poniżej 0,35 MPa. */
        var uStart = s1arr[nSteps1];
        var uStartStab = sMaxStab;
        var wDrops = [];
        for (j = 1; j < loads2.length; j++) wDrops.push(Math.max(0.55, 1.3 - 0.13 * (j - 1)) + rnd() * 0.25);
        var drops = distribute(R, wDrops, 2);
        var u = [uStart], ustab = [uStartStab];
        var cur = sMaxStab;
        for (j = 1; j < loads2.length; j++) { cur -= drops[j - 1]; u.push(cur); ustab.push(cur - (rnd() < 0.8 ? 1 : 2)); }
        var residual = ustab[ustab.length - 1];

        /* ---- ETAP III: obciążenie wtórne 0,05–0,35 MPa ---- */
        var nSteps3 = Math.round(maxP / 0.05);
        var loads3 = []; for (i = 1; i <= nSteps3; i++) loads3.push(i * 0.05);
        var inc3 = new Array(nSteps3 - 1).fill(0);
        var rIdx3 = [];
        for (j = 0; j < nSteps3 - 1; j++) { var lp3 = Math.round(loads3[j + 1] * 100); if (lp3 > loH && lp3 <= hiH) rIdx3.push(j); }
        var w3 = rIdx3.map(function (_, jj) { return 0.72 + 0.22 * jj + rnd() * 0.15; });
        var dRange3 = distribute(D43, w3, 3);
        rIdx3.forEach(function (idx, jj) { inc3[idx] = dRange3[jj]; });
        var avg3 = D43 / rIdx3.length;
        var firstR3 = rIdx3[0], lastR3 = rIdx3[rIdx3.length - 1];
        for (j = 0; j < firstR3; j++) inc3[j] = Math.max(2, Math.round(avg3 * (0.22 + rnd() * 0.15)));
        for (j = lastR3 + 1; j < nSteps3 - 1; j++) inc3[j] = Math.max(5, Math.round(avg3 * (0.88 + rnd() * 0.2)));
        var seat = 2 + Math.floor(rnd() * 4);
        var s3arr = [residual + seat];
        for (j = 0; j < nSteps3 - 1; j++) s3arr.push(s3arr[j] + inc3[j]);
        /* drugie odczyty etapu III (wiersze „-”): jak w etapie I, przyrost
           stabilizacji na granicach zakresu obliczeń jest wyrównany, żeby
           różnica drugich odczytów s4-s3 była dokładnie D43 */
        var off3 = s3arr.map(function () { return rnd() < 0.8 ? 1 : 2; });
        var loI3 = Math.round(lo * 20) - 1, hiI3 = Math.round(hi * 20) - 1;
        if (loI3 >= 0 && hiI3 < off3.length) off3[hiI3] = off3[loI3];
        var stab3 = s3arr.map(function (v, idx) { return v + off3[idx]; });

        /* ---- wyniki z DRUGICH odczytów (po odczekaniu 2 min / po ustabilizowaniu,
           wiersze „-”): s1 i s2 to drugie odczyty przy dolnym i górnym obciążeniu
           zakresu w etapie I, s3 i s4 analogicznie w etapie III; Δs, E1, E2
           i I0 liczone są z tych drugich wartości ---- */
        function atLoad(arr, loads, p) { var ph = Math.round(p * 100); return arr[loads.findIndex(function (x) { return Math.round(x * 100) === ph; })]; }
        var s1 = atLoad(stab1, loads1, lo), s2 = atLoad(stab1, loads1, hi);
        var s3 = atLoad(stab3, loads3, lo), s4 = atLoad(stab3, loads3, hi);
        var ds21 = s2 - s1, ds43 = s4 - s3;
        var E1 = k / (ds21 / 100), E2 = k / (ds43 / 100), I0 = E2 / E1;

        return {
          preset: preset, normLabel: PRESETS[normKey].label,
          maxP: maxP, rangeClamped: rangeClamped, baseLo: basePreset.lo, baseHi: basePreset.hi,
          loads1: loads1, s1arr: s1arr, stab1: stab1,
          loads2: loads2, u: u, ustab: ustab, uStart: uStart, uStartStab: uStartStab,
          loads3: loads3, s3arr: s3arr, stab3: stab3,
          s1: s1, s2: s2, ds21: ds21, E1: E1, s3: s3, s4: s4, ds43: ds43, E2: E2, I0: I0,
          E2t: E2t, I0t: I0t
        };
      }

      /* ===== ręczne korekty wyników strzałkami (panel wyników) =====
         Strzałki przy E2 (krok 0,1 MPa) i I0 (krok 0,05) w bloku wyników
         każdego badania przeliczają TYLKO to badanie, zachowując kształt
         krzywej osiadania w proporcjach: przyrosty odczytów etapu są
         skalowane proporcjonalnie do nowego Δs = k/E (k i zakres
         obliczeń z normy i rodzaju warstwy tego badania), a różnice
         między pierwszym a drugim odczytem (stabilizacja) zostają bez
         zmian, więc z drugich odczytów wychodzą dokładnie nowe s i Δs.
         — zmiana E2: nowe Δs4-3 dla etapu III; I0 bez zmian, więc
           E1 = E2/I0 i etap I skaluje się do nowego Δs2-1;
         — zmiana I0: E1 = E2/I0 i etap I skaluje się do nowego Δs2-1,
           etap III bez zmian (jego Δs i E2 zostają).
         Przeskalowanie etapu I zmienia odczyt końcowy, więc etap II
         i początek etapu III przesuwają się o tę samą deltę (początek
         odciążania nadal jest przepisany z końca obciążania, a kształt
         odciążania bez zmian). Po korekcie odczyty trzymane są
         z dokładnością poniżej 0,01 mm (na arkuszu wyświetlane jak
         dotychczas, do 0,01 mm) — tylko tak krok E2 co 0,1 MPa jest
         osiągalny, bo przy samych setnych mm wartości E = k/Δs
         skakałyby co kilka MPa. */
      function rescaleCurve(readings, stab, loPos, hiPos, newDelta) {
        var n = readings.length, i;
        var inc = [0];
        for (i = 1; i < n; i++) inc.push(readings[i] - readings[i - 1]);
        var off = [];
        for (i = 0; i < n; i++) off.push(stab[i] === null || stab[i] === undefined ? null : stab[i] - readings[i]);
        var oldDelta = readings[hiPos] - readings[loPos];
        if (!(oldDelta > 0) || !(newDelta > 0)) return { readings: readings, stab: stab };
        var factor = newDelta / oldDelta;
        var ni = inc.slice();
        var sumB = 0, maxBi = -1, maxBv = -1;
        for (i = loPos + 1; i <= hiPos; i++) {
          ni[i] = Math.max(0.2, inc[i] * factor);
          sumB += ni[i];
          if (ni[i] > maxBv) { maxBv = ni[i]; maxBi = i; }
        }
        /* korekta sumy na największym przyroście zakresu: suma przyrostów
           w zakresie ma dać dokładnie nowe Δs */
        if (maxBi >= 0) ni[maxBi] += newDelta - sumB;
        for (i = 1; i <= loPos; i++) ni[i] = Math.max(0.2, inc[i] * factor);
        for (i = hiPos + 1; i < n; i++) ni[i] = Math.max(0.2, inc[i] * factor);
        var r = [readings[0]];
        for (i = 1; i < n; i++) r.push(r[i - 1] + ni[i]);
        var s = [];
        for (i = 0; i < n; i++) s.push(off[i] === null ? null : r[i] + off[i]);
        return { readings: r, stab: s };
      }
      function shiftVals(arr, d) {
        return arr.map(function (v) { return v === null || v === undefined ? v : v + d; });
      }
      function recomputeResults(t) {
        var loI1 = Math.round(t.preset.lo * 20), hiI1 = Math.round(t.preset.hi * 20);
        t.s1 = t.stab1[loI1]; t.s2 = t.stab1[hiI1]; t.ds21 = t.s2 - t.s1;
        var loI3 = Math.round(t.preset.lo * 20) - 1, hiI3 = Math.round(t.preset.hi * 20) - 1;
        t.s3 = t.stab3[loI3]; t.s4 = t.stab3[hiI3]; t.ds43 = t.s4 - t.s3;
        t.E1 = t.preset.k / (t.ds21 / 100);
        t.E2 = t.preset.k / (t.ds43 / 100);
        t.I0 = t.E2 / t.E1;
      }
      function rescaleStageI(t, newDelta) {
        var loPos = Math.round(t.preset.lo * 20), hiPos = Math.round(t.preset.hi * 20);
        var oldStabEnd = t.stab1[t.stab1.length - 1];
        var res = rescaleCurve(t.s1arr, t.stab1, loPos, hiPos, newDelta);
        t.s1arr = res.readings; t.stab1 = res.stab;
        var dE = t.stab1[t.stab1.length - 1] - oldStabEnd;
        t.uStart = t.s1arr[t.s1arr.length - 1];
        t.uStartStab = t.stab1[t.stab1.length - 1];
        if (dE) {
          t.u = shiftVals(t.u, dE);
          t.ustab = shiftVals(t.ustab, dE);
          t.s3arr = shiftVals(t.s3arr, dE);
          t.stab3 = shiftVals(t.stab3, dE);
        }
      }
      function rescaleStageIII(t, newDelta) {
        var loPos = Math.round(t.preset.lo * 20) - 1, hiPos = Math.round(t.preset.hi * 20) - 1;
        var res = rescaleCurve(t.s3arr, t.stab3, loPos, hiPos, newDelta);
        t.s3arr = res.readings; t.stab3 = res.stab;
      }
      function applyE2Change(t, E2new) {
        rescaleStageIII(t, 100 * t.preset.k / E2new);
        var E1new = E2new / t.I0;
        rescaleStageI(t, 100 * t.preset.k / E1new);
        recomputeResults(t);
        t.E2t = E2new;
      }
      function applyI0Change(t, I0new) {
        var E1new = t.E2 / I0new;
        rescaleStageI(t, 100 * t.preset.k / E1new);
        recomputeResults(t);
        t.I0t = I0new;
      }
      function applyTargets(t, E2new, I0new) {
        if (!t || t.blank) return;
        applyE2Change(t, E2new);
        applyI0Change(t, I0new);
      }
      function stepperHTML(kind, idx, base, lo, hi) {
        var label = kind === "e2" ? "E2" : "I0";
        var upDis = base >= hi - 1e-9 ? " disabled" : "";
        var dnDis = base <= lo + 1e-9 ? " disabled" : "";
        return "<span class=\"stepper\">" +
          "<button type=\"button\" data-step=\"" + kind + "\" data-dir=\"1\" data-idx=\"" + idx + "\" aria-label=\"" + label + " w górę\"" + upDis + ">▲</button>" +
          "<button type=\"button\" data-step=\"" + kind + "\" data-dir=\"-1\" data-idx=\"" + idx + "\" aria-label=\"" + label + " w dół\"" + dnDis + ">▼</button></span>";
      }
      function buildRowInfoHTML(t, idx, ranges) {
        var cols = ["A", "B", "C"];
        var head = "<span class=\"tname\">Badanie " + (idx + 1) +
          " (arkusz " + (Math.floor(idx / 3) + 1) + ", kol. " + cols[idx % 3] + ")</span>";
        if (t.blank) {
          return head +
            "<span>E1: <b>—</b></span>" +
            "<span>E2: <b>—</b></span>" +
            "<span>I0: <b>—</b></span>";
        }
        var reqE1 = parseNum(document.getElementById("f_wymE1").value, NaN);
        var reqE2 = parseNum(document.getElementById("f_wymE2").value, NaN);
        var reqIo = parseNum(document.getElementById("f_wymIo").value, NaN);
        function badge(ok) {
          if (ok === null) return "";
          return ok ? " <span class=\"pass\">✓ spełnia</span>" : " <span class=\"fail\">✗ nie spełnia</span>";
        }
        return head +
          "<span>E1: <b>" + fmt(t.E1, 1) + " MPa</b>" + badge(isFinite(reqE1) ? t.E1 >= reqE1 : null) + "</span>" +
          "<span>E2: <b>" + fmt(t.E2, 1) + " MPa</b>" + stepperHTML("e2", idx, Math.round(t.E2 * 10) / 10, ranges.e2lo, ranges.e2hi) + " (wylosowany cel " + fmt(t.E2t, 1) + ")" + badge(isFinite(reqE2) ? t.E2 >= reqE2 : null) + "</span>" +
          "<span>I0: <b>" + fmt(t.I0, 2) + "</b>" + stepperHTML("i0", idx, Math.round(t.I0 * 100) / 100, ranges.i0lo, ranges.i0hi) + " (wylosowany cel " + fmt(t.I0t, 2) + ")" + badge(isFinite(reqIo) ? t.I0 <= reqIo : null) + "</span>";
      }
      /* korekta strzałką przelicza badanie od nowa, więc ręczne poprawki
         komórek tego badania na arkuszu (cellOverrides) przestałyby się
         zgadzać z nowymi odczytami — są dla tego badania kasowane */
      function clearOverridesForTest(idx) {
        var sheetIdx = Math.floor(idx / 3), col = idx % 3;
        Object.keys(cellOverrides).forEach(function (key) {
          var m;
          if ((m = /^m\d_(\d+)_\d+_(\d)$/.exec(key)) && Number(m[1]) === sheetIdx && Number(m[2]) === col) delete cellOverrides[key];
          else if ((m = /^sum_(\d+)_.+_(\d)$/.exec(key)) && Number(m[1]) === sheetIdx && Number(m[2]) === col) delete cellOverrides[key];
        });
      }
      function refreshTest(idx) {
        var t = currentTests[idx];
        if (!t) return;
        var sheetIdx = Math.floor(idx / 3);
        var totalSheets = Math.ceil(currentTests.length / 3);
        var sheets = sheetsWrap.querySelectorAll(".sheet");
        if (sheets[sheetIdx]) {
          renderSheet(sheets[sheetIdx], currentTests.slice(sheetIdx * 3, sheetIdx * 3 + 3), sheetIdx, totalSheets, sheetIdx * 3 + 1);
        }
        var row = document.getElementById("resultsBox").children[idx];
        if (row) row.querySelector(".tinfo").innerHTML = buildRowInfoHTML(t, idx, getRanges());
      }
      function handleStep(idx, kind, dir) {
        var t = currentTests[idx];
        if (!t || t.blank) return;
        var ranges = getRanges();
        if (kind === "e2") {
          var baseE = Math.round(t.E2 * 10) / 10;
          var targetE = Math.round((baseE + dir * 0.1) * 10) / 10;
          if (targetE > ranges.e2hi) targetE = ranges.e2hi;
          if (targetE < ranges.e2lo) targetE = ranges.e2lo;
          if (Math.abs(targetE - baseE) < 1e-9) return;
          applyE2Change(t, targetE);
        } else {
          var baseI = Math.round(t.I0 * 100) / 100;
          var targetI = Math.round((baseI + dir * 0.05) * 100) / 100;
          if (targetI > ranges.i0hi) targetI = ranges.i0hi;
          if (targetI < ranges.i0lo) targetI = ranges.i0lo;
          if (Math.abs(targetI - baseI) < 1e-9) return;
          applyI0Change(t, targetI);
        }
        /* korekta zapisana jako docelowe E2/I0 badania: kolejne rendery
           (np. po wpisaniu danych nagłówkowych) nałożą ją na świeżo
           wygenerowane badanie zamiast ją zgubić. Działa też dla badań
           „Zostaw" — to ręczna korekta, nie generowanie */
        stepAdjust[idx] = { E2: t.E2, I0: t.I0 };
        clearOverridesForTest(idx);
        refreshTest(idx);
      }

      /* ===== edycja wartości bezpośrednio na arkuszu =====
         Każda wygenerowana wartość na arkuszu (odczyty etapów I–III,
         także w pustych wierszach powyżej maks. ciśnienia, wartości
         s1–s4, Δs, E1, E2, I0 oraz etykiety stopni obciążenia) jest
         contenteditable. Ręczne poprawki NIE przeliczają wyników —
         użytkownik poprawia świadomie, a blok wyników też jest
         edytowalny. Poprawki pomiarów i wyników trzymane są w
         cellOverrides pod kluczami pozycji komórki, więc przetrwają
         renderowania niezwiązane z generowaniem (np. wpisywanie danych
         nagłówkowych w panelu), a kasowane są dopiero przy ponownym
         generowaniu / zmianie ustawień generowania w panelu
         (clearCellOverrides w obsłudze tych kontrolek). Wartości
         nagłówkowe na arkuszu po edycji trafiają z powrotem do
         odpowiedniego pola panelu (a miejsce badania — do testMarks),
         więc synchronizacja nagłówka ich nie nadpisuje. */
      var cellOverrides = {};
      /* stan po przycisku „Zeruj wartości badań": arkusz pokazuje puste
         miejsca na wartości (struktura tabel i etykiety bez zmian),
         dopóki użytkownik nie wygeneruje odczytów od nowa albo nie
         zmieni ustawień generowania. Każde wyczyszczenie poprawek
         (clearCellOverrides — wołane przy generowaniu i zmianie
         ustawień generowania) kasuje też ten stan. */
      var testsCleared = false;
      /* zaznaczenia „Zostaw" przy badaniach (indeks = numer badania)
         oraz ostatnio wygenerowane badania — na ich podstawie ponowne
         generowanie pomija zaznaczone badania */
      var keepFlags = [];
      var prevTests = [];
      /* ręczne korekty strzałkami przy wynikach: docelowe E2/I0 per
         badanie (indeks = numer badania). Nakładane na świeżo
         wygenerowane badanie przy każdym renderze, żeby korekta nie
         znikała przy przeliczeniach strony (np. wpisywaniu danych
         nagłówkowych); czyszczone razem z poprawkami arkusza przy
         ponownym generowaniu i zmianie ustawień generowania
         (clearCellOverrides) */
      var stepAdjust = [];
      /* badania z ostatniego renderu — na tych obiektach działają
         strzałki korygujące (ten sam obiekt co w prevTests) */
      var currentTests = [];
      /* kasowanie ręcznych poprawek na arkuszu przed ponownym
         generowaniem: poprawki badań zaznaczonych „Zostaw" zostają,
         bo ich wartości przy generowaniu się nie zmieniają; etykiety
         stopni obciążenia (wspólne dla całego arkusza) zostają, gdy
         choć jedno badanie z tego arkusza jest zaznaczone */
      function clearCellOverrides() {
        var kept = {};
        Object.keys(cellOverrides).forEach(function (key) {
          var sheetIdx = null, col = null, m;
          if ((m = /^sum_(\d+)_.+_(\d)$/.exec(key))) { sheetIdx = Number(m[1]); col = Number(m[2]); }
          else if ((m = /^m\d_(\d+)_\d+_(\d)$/.exec(key))) { sheetIdx = Number(m[1]); col = Number(m[2]); }
          else if ((m = /^ld\d_(\d+)_\d+$/.exec(key))) { sheetIdx = Number(m[1]); }
          if (sheetIdx === null) return;
          if (col !== null) {
            if (keepFlags[sheetIdx * 3 + col]) kept[key] = cellOverrides[key];
          } else {
            for (var c = 0; c < 3; c++) {
              if (keepFlags[sheetIdx * 3 + c]) { kept[key] = cellOverrides[key]; break; }
            }
          }
        });
        cellOverrides = kept;
        testsCleared = false;
        stepAdjust = [];
      }
      function hasOverride(key) { return Object.prototype.hasOwnProperty.call(cellOverrides, key); }
      function escapeHtml(str) {
        return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
      }
      /* bez atrybutu title na komórkach: tytuł przesłaniałby prawdziwą
         wartość jako nazwę dostępną komórki; sygnałem edytowalności na
         ekranie jest zmiana tła po najechaniu i po kliknięciu */

      /* wiersz tabeli pomiarowej: obciążenie + do 3 wartości (kolumny A, B, C);
         komórki są edytowalne na arkuszu (contenteditable), klucz edycji
         identyfikuje etap, arkusz, wiersz i kolumnę */
      function rowHTML(loadLabel, valsH, isStab, keys, loadKey) {
        var loadTxt = loadKey && hasOverride(loadKey) ? escapeHtml(cellOverrides[loadKey]) : escapeHtml(loadLabel);
        var h = "<tr" + (isStab ? " class=\"stab\"" : "") + "><td class=\"load\" contenteditable=\"true\" spellcheck=\"false\"" +
          (loadKey ? " data-edit-key=\"" + loadKey + "\"" : "") + ">" + loadTxt + "</td>";
        for (var c = 0; c < 3; c++) {
          var v = valsH[c];
          var key = keys ? keys[c] : null;
          var txt = key && hasOverride(key) ? escapeHtml(cellOverrides[key]) : (v === null || v === undefined ? "" : fmt(v / 100, 2));
          h += "<td class=\"v val\" contenteditable=\"true\" spellcheck=\"false\"" +
            (key ? " data-edit-key=\"" + key + "\"" : "") + ">" + txt + "</td>";
        }
        return h + "</tr>";
      }
      function q(root, id) { return root.querySelector("[id=\"" + id + "\"]"); }
      function setCell(root, id, txt) { var el = q(root, id); if (el) el.textContent = txt; }

      /* szablon arkusza (układ oryginału) — klonowany dla kolejnych arkuszy */
      var sheetsWrap = document.getElementById("sheetsWrap");
      var sheetTemplate = document.getElementById("sheet").cloneNode(true);
      var sheetCount = 0;

      function ensureSheets(n) {
        if (n === sheetCount && sheetsWrap.querySelectorAll(".sheet").length === n) return;
        while (sheetsWrap.firstChild) sheetsWrap.removeChild(sheetsWrap.firstChild);
        for (var s = 0; s < n; s++) {
          var lab = document.createElement("div");
          lab.className = "sheet-label";
          sheetsWrap.appendChild(lab);
          sheetsWrap.appendChild(sheetTemplate.cloneNode(true));
        }
        sheetCount = n;
        syncHeaders();
      }

      function renderSheet(sheetEl, tests, sheetIdx, totalSheets, firstTestNo) {
        var g0 = tests[0];
        function colVals(fn) { var a = []; for (var c = 0; c < 3; c++) a.push(tests[c] ? fn(tests[c]) : null); return a; }
        function editKeys(stage, row) {
          var ks = [];
          for (var c = 0; c < 3; c++) ks.push("m" + stage + "_" + sheetIdx + "_" + row + "_" + c);
          return ks;
        }
        function loadKey(stage, row) { return "ld" + stage + "_" + sheetIdx + "_" + row; }
        var h1 = "", i, r1 = 0;
        for (i = 0; i < g0.loads1.length; i++) {
          (function (idx) {
            h1 += rowHTML(fmtLoad(g0.loads1[idx]), colVals(function (t) { return t.s1arr[idx]; }), false, editKeys(1, r1), loadKey(1, r1)); r1++;
            if (idx > 0) { h1 += rowHTML("-", colVals(function (t) { return t.stab1[idx]; }), true, editKeys(1, r1), loadKey(1, r1)); r1++; }
          })(i);
        }
        /* pełny układ oryginału: tabela NIE kurczy się przy niższym maks.
           ciśnieniu — stopnie obciążenia powyżej maks. ciśnienia zostają
           w tabeli jako puste wiersze (etykieta stopnia i wiersz „-”,
           odczyty puste), więc liczba wierszy etapu I jest zawsze taka
           jak przy pełnym zakresie (do 0,45 MPa), niezależnie od maks.
           ciśnienia; odczyty generowane są tylko do maks. ciśnienia */
        for (var fp1 = Math.round(g0.maxP * 100) + 5; fp1 <= 45; fp1 += 5) {
          h1 += rowHTML(fmtLoad(fp1 / 100), [null, null, null], false, editKeys(1, r1), loadKey(1, r1)); r1++;
          h1 += rowHTML("-", [null, null, null], true, editKeys(1, r1), loadKey(1, r1)); r1++;
        }
        q(sheetEl, "tbStage1").innerHTML = h1;
        var h2 = "", r2 = 0;
        /* etap II: stopnie są stałe — odciążanie ZAWSZE zaczyna się
           od 0,35 MPa (0,35 / 0,25 / 0,15 / 0,05 / 0,00), niezależnie
           od maks. ciśnienia pompowania; pierwszy wiersz ma przepisane
           wartości z końca etapu I (u[0] / ustab[0] to uStart /
           uStartStab z generate). Blok ma więc zawsze 5 stopni;
           pętla domykająca poniżej zostaje jako zabezpieczenie, gdyby
           stopni było kiedyś mniej. */
        for (i = 0; i < g0.loads2.length; i++) {
          (function (idx) {
            h2 += rowHTML(fmtLoad(g0.loads2[idx]), colVals(function (t) { return t.u[idx]; }), false, editKeys(2, r2), loadKey(2, r2)); r2++;
            h2 += rowHTML("-", colVals(function (t) { return t.ustab[idx]; }), true, editKeys(2, r2), loadKey(2, r2)); r2++;
          })(i);
        }
        for (var pb2 = g0.loads2.length; pb2 < 5; pb2++) {
          h2 += rowHTML("", [null, null, null], false, editKeys(2, r2), loadKey(2, r2)); r2++;
          h2 += rowHTML("-", [null, null, null], true, editKeys(2, r2), loadKey(2, r2)); r2++;
        }
        q(sheetEl, "tbStage2").innerHTML = h2;
        var h3 = "", r3 = 0;
        for (i = 0; i < g0.loads3.length; i++) {
          (function (idx) {
            h3 += rowHTML(fmtLoad(g0.loads3[idx]), colVals(function (t) { return t.s3arr[idx]; }), false, editKeys(3, r3), loadKey(3, r3)); r3++;
            h3 += rowHTML("-", colVals(function (t) { return t.stab3[idx]; }), true, editKeys(3, r3), loadKey(3, r3)); r3++;
          })(i);
        }
        /* etap III: jak etap I — puste wiersze stopni powyżej maks.
           ciśnienia aż do pełnego zakresu 0,45 MPa */
        for (var fp3 = Math.round(g0.maxP * 100) + 5; fp3 <= 45; fp3 += 5) {
          h3 += rowHTML(fmtLoad(fp3 / 100), [null, null, null], false, editKeys(3, r3), loadKey(3, r3)); r3++;
          h3 += rowHTML("-", [null, null, null], true, editKeys(3, r3), loadKey(3, r3)); r3++;
        }
        q(sheetEl, "tbStage3").innerHTML = h3;

        /* etykiety wierszy bloku wyników są stałe jak we wzorze
           WZOR-TVSS (s1 =, s2 =, …) — bez dopisków o obciążeniach */
        var metrics = [
          ["r_s1", function (t) { return fmt(t.s1 / 100, 2); }],
          ["r_s2", function (t) { return fmt(t.s2 / 100, 2); }],
          ["r_ds21", function (t) { return fmt(t.ds21 / 100, 2); }],
          ["r_e1", function (t) { return fmt(t.E1, 1); }],
          ["r_s3", function (t) { return fmt(t.s3 / 100, 2); }],
          ["r_s4", function (t) { return fmt(t.s4 / 100, 2); }],
          ["r_ds43", function (t) { return fmt(t.ds43 / 100, 2); }],
          ["r_e2", function (t) { return fmt(t.E2, 1); }],
          ["r_i0", function (t) { return fmt(t.I0, 2); }]
        ];
        metrics.forEach(function (m) {
          for (var c = 0; c < 3; c++) {
            var skey = "sum_" + sheetIdx + "_" + m[0] + "_" + c;
            var el = q(sheetEl, m[0] + "_" + c);
            if (el) {
              el.setAttribute("data-edit-key", skey);
              el.textContent = hasOverride(skey) ? cellOverrides[skey] : (tests[c] && !tests[c].blank ? m[1](tests[c]) : "");
            }
          }
        });
        /* miejsce badania osobno dla każdego badania: wartość z okienka
           „miejsce” w bloku wyników tego badania w panelu trafia U GÓRY
           arkusza — do nagłówkowego wiersza „Miejsce badania”, w obszarze
           wartości tego wiersza, po jednej wartości dla badań A, B i C.
           Na arkuszu pojawia się SAMA wartość: bez obrysu i bez napisu
           „miejsce” — napis „miejsce” jest tylko etykietą okienka
           w panelu na stronie. */
        for (var mc = 0; mc < 3; mc++) {
          setCell(sheetEl, "mj_" + mc, tests[mc] ? (tests[mc].mark || "") : "");
        }
        setCell(sheetEl, "pageno", "strona " + (sheetIdx + 1) + " z " + totalSheets);
        /* wszystkie wartości nagłówkowe, miejsca badania i wartości
           bloku wyników na tym arkuszu są edytowalne kliknięciem;
           komórki tabel pomiarowych dostały contenteditable już
           w rowHTML. Atrybuty ustawiane przy każdym renderze, bo
           arkusze powstają z klonów szablonu. */
        sheetEl.querySelectorAll("span.val, .sum-val.val").forEach(function (el) {
          el.setAttribute("contenteditable", "true");
          el.setAttribute("spellcheck", "false");
        });
        var lastTestNo = firstTestNo + tests.length - 1;
        var prev = sheetEl.previousElementSibling;
        if (prev && prev.className === "sheet-label") {
          prev.textContent = "Arkusz " + (sheetIdx + 1) + " z " + totalSheets + " — badania " +
            firstTestNo + (lastTestNo > firstTestNo ? "–" + lastTestNo : "") +
            " (kolumny A" + (tests.length > 1 ? ", B" : "") + (tests.length > 2 ? ", C" : "") + ")";
        }
      }

      /* ===== obsługa edycji na arkuszu (delegacja na #sheetsWrap) =====
         - komórki z data-edit-key (odczyty, stopnie obciążenia, wyniki):
           zapis poprawki do cellOverrides; bez przeliczania czegokolwiek;
         - wartości nagłówkowe (id p_*): zapis z powrotem do pola panelu
           o tym samym data-bind (daty: z formatu dd.mm.rrrr na ISO pola
           kalendarza); propagacja na pozostałe arkusze dopiero po
           zakończeniu edycji (focusout -> syncHeaders), żeby nie gubić
           fokusu i kursora w trakcie pisania;
         - miejsca badania (id mj_*): zapis do testMarks i do okienka
           „miejsce” w panelu.
         Edycja działa tak samo w podglądzie wydruku (body.print-view),
         bo arkusze zostają w tym samym drzewie, a wydruk pokazuje
         bieżącą treść komórek. */
      function sheetIndexOf(el) {
        var sh = el.closest ? el.closest(".sheet") : null;
        if (!sh) return 0;
        var all = sheetsWrap.querySelectorAll(".sheet");
        for (var i = 0; i < all.length; i++) if (all[i] === sh) return i;
        return 0;
      }
      function panelInputForBind(bindId) {
        var inputs = document.querySelectorAll("[data-bind]");
        for (var i = 0; i < inputs.length; i++) if (inputs[i].getAttribute("data-bind") === bindId) return inputs[i];
        return null;
      }
      function sheetDateToISO(txt) {
        var m = /^\s*(\d{1,2})\.(\d{1,2})\.(\d{4})\s*$/.exec(txt);
        if (m) {
          var d = m[1].length < 2 ? "0" + m[1] : m[1];
          var mo = m[2].length < 2 ? "0" + m[2] : m[2];
          return m[3] + "-" + mo + "-" + d;
        }
        return /^\d{4}-\d{2}-\d{2}$/.test(String(txt).trim()) ? String(txt).trim() : null;
      }
      function handleSheetEdit(el, finished) {
        var key = el.getAttribute("data-edit-key");
        if (key) { cellOverrides[key] = el.textContent.trim(); return; }
        var id = el.getAttribute("id") || "";
        if (id.indexOf("mj_") === 0) {
          var col = Number(id.slice(3)) || 0;
          var gi = sheetIndexOf(el) * 3 + col;
          testMarks[gi] = el.textContent.trim();
          var minp = document.querySelector("input[data-mark-idx=\"" + gi + "\"]");
          if (minp && minp.value !== testMarks[gi]) minp.value = testMarks[gi];
          return;
        }
        if (id.indexOf("p_") === 0) {
          var inp = panelInputForBind(id);
          if (!inp) return;
          var txt = el.textContent.trim();
          if (inp.type === "date") {
            var iso = sheetDateToISO(txt);
            if (iso) inp.value = iso;
            if (finished) syncHeaders();
          } else {
            inp.value = txt;
            if (finished) syncHeaders();
          }
        }
      }
      sheetsWrap.addEventListener("input", function (e) {
        var el = e.target.closest ? e.target.closest("[contenteditable=\"true\"]") : null;
        if (el && sheetsWrap.contains(el)) handleSheetEdit(el, false);
      });
      sheetsWrap.addEventListener("focusout", function (e) {
        var el = e.target.closest ? e.target.closest("[contenteditable=\"true\"]") : null;
        if (el && sheetsWrap.contains(el)) handleSheetEdit(el, true);
      });
      sheetsWrap.addEventListener("keydown", function (e) {
        var el = e.target.closest ? e.target.closest("[contenteditable=\"true\"]") : null;
        if (!el) return;
        if (e.key === "Enter") { e.preventDefault(); el.blur(); }
      });
      sheetsWrap.addEventListener("paste", function (e) {
        var el = e.target.closest ? e.target.closest("[contenteditable=\"true\"]") : null;
        if (!el) return;
        e.preventDefault();
        var txt = (e.clipboardData || window.clipboardData).getData("text/plain") || "";
        txt = txt.replace(/\s*\n\s*/g, " ");
        document.execCommand("insertText", false, txt);
      });

      function getCount() {
        var n = parseInt(document.getElementById("inCount").value, 10);
        return isFinite(n) ? Math.min(10, Math.max(1, n)) : 3;
      }

      /* ===== podpowiedzi zakresów E2/I0 zależne od normy i podłoża =====
         Normy nie podają sztywnych ramek E2 dla kategorii z druku (0,25/0,35/0,45 MPa
         to obciążenia końcowe i zakresy obliczeń) — poniższe wartości to podpowiedzi
         edytowalne przez użytkownika. */
      var PN_SUGGEST = [
        { e2: [60, 80], note: "Minimum normowe E2 wg PN-S-02205:1998: <strong>45 MPa — grunty spoiste, 60 MPa — grunty niespoiste</strong>; zalecany zakres losowania E2 ustawiono na <strong>60–80 MPa</strong>. I0 ≤ 2,2." },
        { e2: [100, 120], note: "Wartość z dokumentacji projektowej — w praktyce najczęściej <strong>E2 ≥ 100 MPa</strong>; norma PN-S-02205:1998 nie podaje wartości E2 dla podłoża ulepszonego. Zalecany zakres losowania E2 ustawiono na <strong>100–120 MPa</strong>. I0 ≤ 2,2." },
        { e2: [120, 160], note: "Wartość projektowa — norma PN-S-02205:1998 <strong>nie podaje</strong> wartości E2 dla sztywnego wzmocnienia. Zalecany zakres losowania E2 ustawiono na <strong>120–160 MPa</strong>. I0 ≤ 2,2." }
      ];
      /* Tablica 5 Id-3: wymagany Eo [MPa]; wiersze vmax: ≤80, 80–120, 120–160, 160–200, 200–250;
         kolumny T: ≥25, 10–25, 3–10, <3 Tg/rok */
      var ID3_EO = {
        nowa:  [[100, 90, 80, 80], [110, 100, 90, 80], [120, 110, 100, 90], [120, 120, 110, 100], [120, 120, 120, 110]],
        ekspl: [[50, 45, 40, 40], [60, 55, 45, 40], [70, 60, 50, 45], [80, 70, 60, 55], [80, 80, 80, 70]]
      };
      function setRangeInputs(e2lo, e2hi, i0lo, i0hi) {
        if (e2lo !== null) document.getElementById("inE2from").value = e2lo;
        if (e2hi !== null) document.getElementById("inE2to").value = e2hi;
        if (i0lo !== null) document.getElementById("inI0from").value = i0lo;
        if (i0hi !== null) document.getElementById("inI0to").value = i0hi;
      }
      function applySuggestion() {
        var normKey = document.getElementById("inNorm").value;
        /* sekcja parametrów Id-3: przy normie drogowej PN-S-02205 cała
           sekcja jest schowana (hidden na #id3Section — nagłówek
           i pola niedostępne), bo parametry dotyczą tylko normy
           kolejowej; przy Id-3 sekcja wraca. Stanu zwinięcia pól
           (#id3Box) ta funkcja NIE rusza: zwinięcie/rozwinięcie należy
           do przycisku #btnToggleId3, a wartości vmax/T/linii zostają
           zachowane niezależnie od zwinięcia i od przełączania norm. */
        var id3Section = document.getElementById("id3Section");
        if (normKey === "pn") {
          id3Section.hidden = true;
          var idx = Number(document.getElementById("inPreset").value) || 0;
          var s = PN_SUGGEST[idx];
          setRangeInputs(s.e2[0], s.e2[1], 1.7, 2.2);
        } else {
          id3Section.hidden = false;
          var v = Number(document.getElementById("inVmax").value) || 0;
          var t = Number(document.getElementById("inT").value) || 0;
          var linia = document.getElementById("inLinia").value;
          var eo = ID3_EO[linia][v][t];
          /* Zalecane E2 w Id-3 NIE jest jednakowe dla każdego rodzaju podłoża/warstwy:
             tablica 5 podaje Eo dla podtorza (podłoże / nasyp). Warstwa ulepszona musi
             być sztywniejsza od podłoża, a sztywne wzmocnienie — najsztywniejsze,
             dlatego zalecany zakres rośnie wraz z rodzajem:
               podłoże, nasypy:                  Eo      – Eo + 20
               podłoże ulepszone, nasypy ulepsz.: Eo + 20 – Eo + 40
               sztywne wzmocnienie:               Eo + 40 – Eo + 70  */
          var pIdx = Number(document.getElementById("inPreset").value) || 0;
          var ID3_KIND = [
            { addLo: 0, addHi: 20, opis: "tablica 5 Id-3 dotyczy wprost tego rodzaju (podtorze)" },
            { addLo: 20, addHi: 40, opis: "zalecane podwyższenie o +20 MPa względem Eo z tablicy 5 — warstwa ulepszona musi być sztywniejsza od podłoża" },
            { addLo: 40, addHi: 70, opis: "zalecane podwyższenie o +40 MPa względem Eo z tablicy 5 — sztywne wzmocnienie jest najsztywniejszą warstwą" }
          ];
          var kind = ID3_KIND[pIdx] || ID3_KIND[0];
          var kindName = PRESETS.id3.items[pIdx] ? PRESETS.id3.items[pIdx].name : "";
          var e2lo = eo + kind.addLo;
          var e2hi = eo + kind.addHi;
          setRangeInputs(e2lo, e2hi, null, null);
          var vmaxTxt = document.getElementById("inVmax").options[v].textContent;
          var tTxt = document.getElementById("inT").options[t].textContent;
          var liniaTxt = linia === "nowa" ? "nowo budowanej" : "eksploatowanej";
        }
      }

      /* ===== rodzaj gruntu i maks. ciśnienie pompowania =====
         Wybór gruntu wpisuje nazwę gruntu do pola „Rodzaj mater.”
         w danych nagłówkowych (trafia na arkusz; pole można potem ręcznie
         poprawić — tak jak przy automacie pola „Odcinek”).
         Maks. ciśnienie pompowania NIE podąża już za gruntem: ustawia je
         automat normy i rodzaju podłoża/warstwy (applyPressureForNorm
         poniżej) — pole pump z PRESETS dla danej normy i podłoża
         (dla Id-3 podłoża ulepszonego / nasypów ulepszonych: 0,35 MPa).
         Wartości maxP przy gruntach zostają w danych
         wyłącznie jako informacja historyczna i nie są już używane. */
      var SOILS = [
        { name: "Grunt rodzimy", maxP: 0.25 },
        { name: "Ił", maxP: 0.25 },
        { name: "Glina", maxP: 0.25 },
        { name: "Pył", maxP: 0.25 },
        { name: "Piasek gliniasty", maxP: 0.30 },
        { name: "Piasek drobny", maxP: 0.30 },
        { name: "Piasek średni", maxP: 0.35 },
        { name: "Piasek gruby", maxP: 0.35 },
        { name: "Pospółka", maxP: 0.35 },
        { name: "Żwir", maxP: 0.45 },
        { name: "Kruszywo łamane", maxP: 0.45 },
        { name: "Tłuczeń", maxP: 0.45 },
        { name: "Grunt ulepszony chem.", maxP: 0.40 }
      ];
      function buildSoilAndPressure() {
        var sSel = document.getElementById("inSoil");
        sSel.innerHTML = "";
        SOILS.forEach(function (s, idx) {
          var o = document.createElement("option");
          o.value = idx; o.textContent = s.name;
          sSel.appendChild(o);
        });
        sSel.value = "0";
        var pSel = document.getElementById("inMaxP");
        pSel.innerHTML = "";
        for (var h = 15; h <= 50; h += 5) {
          var o2 = document.createElement("option");
          o2.value = (h / 100).toFixed(2);
          o2.textContent = fmt(h / 100, 2);
          pSel.appendChild(o2);
        }
      }
      function applySoil() {
        var soil = SOILS[Number(document.getElementById("inSoil").value) || 0] || SOILS[0];
        document.getElementById("f_rodzaj").value = soil.name;
        syncHeaders();
      }
      /* ===== automat maks. ciśnienia pompowania wg normy i podłoża =====
         Ciśnienie, do którego pompujemy (koniec etapów I i III), zmienia
         się AUTOMATYCZNIE przy zmianie wybranej normy (PN-S-02205
         drogowa ↔ Id-3 kolejowa) oraz rodzaju podłoża/warstwy: ciśnieniem
         docelowym jest pole pump w PRESETS dla danej normy i podłoża
         — końcowe obciążenie etapu z tabeli tej normy na dole arkusza:
           Id-3:        podłoże/nasypy 0,25; podłoże ulepszone,
                        nasypy ulepszone 0,35;
                        sztywne wzmocnienie 0,45 MPa;
           PN-S-02205:  podłoże/nasypy 0,25; podłoże ulepszone 0,35;
                        sztywne wzmocnienie 0,45 MPa.
         Uwaga: pump NIE jest górną granicą zakresu obliczeniowego —
         zakres obliczeń E1/E2 (pola lo–hi) zostaje bez zmian,
         pompujemy po prostu wyżej, do ciśnienia końcowego normy.
         Kolejność automatów: norma/podłoże wyznacza ciśnienie docelowe,
         a rodzaj gruntu nadal podąża za podłożem (applySoilForPreset).
         Ręczna zmiana maks. ciśnienia w panelu nadal jest możliwa
         i obowiązuje do kolejnej zmiany normy lub podłoża — wtedy
         automat ustawia ciśnienie od nowa. Nowe ciśnienie obowiązuje
         przy kolejnym generowaniu badań; badania „Zostaw” generowanie
         pomija, więc ich odczyty zostają bez zmian. Etap II bez zmian:
         odciążanie zawsze zaczyna się od 0,35 MPa. */
      function applyPressureForNorm() {
        var normKey = document.getElementById("inNorm").value;
        var pIdx = Number(document.getElementById("inPreset").value) || 0;
        var items = PRESETS[normKey] ? PRESETS[normKey].items : [];
        var item = items[pIdx] || items[0];
        if (!item) return;
        var pump = (typeof item.pump === "number") ? item.pump : item.hi;
        document.getElementById("inMaxP").value = pump.toFixed(2);
      }
      /* automat gruntu wg rodzaju podłoża/warstwy: wybór „Rodzaju
         podłoża/warstwy” (inPreset) ustawia „Rodzaj gruntu” (inSoil)
         na książkowy, typowy przykład gruntu dla tego podłoża —
         indeksy do listy SOILS wg indeksu rodzaju podłoża:
           0 podłoże, nasypy            -> „Grunt rodzimy” (SOILS[0])
           1 podłoże ulepszone          -> „Grunt ulepszony chem.” (SOILS[12])
           2 sztywne wzmocnienie        -> „Kruszywo łamane” (SOILS[10])
         (kolejność rodzajów podłoża jest taka sama w Id-3 i w PN-S-02205,
         więc mapowanie działa dla obu norm). Ustawienie gruntu pociąga
         za sobą skutek applySoil(): nazwę na arkusz w polu
         „Rodzaj mater.”. Maks. ciśnienie NIE idzie już za gruntem —
         wyznacza je automat normy i podłoża (applyPressureForNorm).
         Mechanizm jak przy automacie pola „Odcinek”: automat działa przy
         zmianie rodzaju podłoża, a ręczny wybór gruntu (zdarzenie change
         na inSoil -> applySoil) NIE zmienia rodzaju podłoża i obowiązuje
         do kolejnej zmiany rodzaju podłoża. */
      var PRESET_SOIL = [0, 12, 10];
      function applySoilForPreset() {
        var pIdx = Number(document.getElementById("inPreset").value) || 0;
        var soilIdx = PRESET_SOIL[pIdx];
        if (soilIdx === undefined || !SOILS[soilIdx]) soilIdx = 0;
        document.getElementById("inSoil").value = String(soilIdx);
        applySoil();
      }

      /* zakresy docelowych E2 i I0 z walidacją: dolna granica < górna granica */
      function getRanges() {
        var e2a = Math.min(200, Math.max(20, parseNum(document.getElementById("inE2from").value, 60)));
        var e2b = Math.min(200, Math.max(20, parseNum(document.getElementById("inE2to").value, 80)));
        var i0a = Math.min(3.0, Math.max(1.0, parseNum(document.getElementById("inI0from").value, 1.7)));
        var i0b = Math.min(3.0, Math.max(1.0, parseNum(document.getElementById("inI0to").value, 2.2)));
        var problems = [];
        if (e2a >= e2b) { problems.push("E2"); var t = e2a; e2a = e2b; e2b = t; if (e2a >= e2b) e2b = e2a + 1; }
        if (i0a >= i0b) { problems.push("I0"); var u = i0a; i0a = i0b; i0b = u; if (i0a >= i0b) i0b = i0a + 0.1; }
        var msg = document.getElementById("rangeMsg");
        if (problems.length) {
          msg.hidden = false;
          msg.textContent = "Uwaga: w zakresie " + problems.join(" i ") + " dolna granica musi być mniejsza od górnej — poprawiono kolejność granic na potrzeby generowania.";
        } else { msg.hidden = true; msg.textContent = ""; }
        return { e2lo: e2a, e2hi: e2b, i0lo: i0a, i0hi: i0b };
      }

      /* okienka „miejsce” znajdują się w sekcji wyników panelu —
         bezpośrednio pod liniami wyników każdego badania (w jego bloku .trow),
         po jednym na badanie, z etykietą „miejsce”. Wpisane wartości trzymane
         są w testMarks, więc przetrwają ponowne generowanie odczytów
         i zmiany liczby badań, a z panelu trafiają U GÓRY arkusza —
         do nagłówkowego wiersza „Miejsce badania” właściwego arkusza
         (wartość badania A, B lub C), gdzie drukuje się sama wartość,
         bez obrysu i bez napisu „miejsce”. */
      var testMarks = [];

      function render() {
        var count = getCount();
        var ranges = getRanges();
        var totalSheets = Math.ceil(count / 3);
        ensureSheets(totalSheets);
        /* każde badanie losuje własne docelowe E2 i I0 z zakresów (z marginesem od granic
           na zaokrąglenia odczytów), a odczyty są ponawiane, aż policzone E2 i I0
           faktycznie zmieszczą się w podanych zakresach */
        var e2m = Math.min(1.5, (ranges.e2hi - ranges.e2lo) * 0.08);
        var i0m = Math.min(0.05, (ranges.i0hi - ranges.i0lo) * 0.08);

        /* ===== unikalność wyników w obrębie jednego generowania =====
           Wyniki poszczególnych badań nie mogą się dublować: każde badanie
           ma mieć INNE E2 i INNE I0 niż pozostałe badania z tego zestawu
           (para wyników unikalna między badaniami, w granicach ustawionych
           zakresów), a przebiegi osiadań między kolumnami badań nie mogą
           być identyczne ani lustrzanie podobne — odczyty pośrednie też
           mają się różnić, nie tylko wynik końcowy. Dlatego kandydatura
           jest odrzucana i losowana od nowa, gdy:
           — jej E2 (z dokładnością do wyświetlanej 0,1 MPa) albo I0
             (do 0,01) powtarza się z już przyjętym badaniem, albo
           — jej przebieg przyrostów osiadań etapów I i III jest taki sam
             jak innego badania albo jest jego lustrzanym odbiciem
             (przyrosty w odwrotnej kolejności), albo różni się od niego
             na mniej niż 3 pozycjach odczytów pośrednich.
           Badania zaznaczone „Zostaw" nie biorą udziału w losowaniu
           i ich wyników się nie zmienia, ale są rejestrowane jako zajęte
           PRZED losowaniem pozostałych, więc nowe badania nie dublują
           także ich wyników. Gdy samo losowanie długo nie znajduje
           unikalnych wartości (wąski zakres), dobierana jest dokładna
           para (Δs2-1, Δs4-3) dająca jeszcze niewykorzystane E2 i I0
           w granicach zakresu (pickByDeltas), a w ostateczności cele
           rozsuwa się minimalnie co 0,1 MPa / 0,01 I0 w granicach
           zakresu (spacedFallback). */
        function diffsOf(arr) {
          var d = [];
          if (arr) for (var j = 1; j < arr.length; j++) d.push(arr[j] - arr[j - 1]);
          return d;
        }
        function trajShape(t, mirror) {
          var d1 = diffsOf(t.s1arr), d3 = diffsOf(t.s3arr);
          if (mirror) { d1 = d1.slice().reverse(); d3 = d3.slice().reverse(); }
          return d1.join(",") + "|" + d3.join(",");
        }
        function trajDiffCount(a, b) {
          var n = 0;
          ["s1arr", "stab1", "u", "ustab", "s3arr", "stab3"].forEach(function (f) {
            var x = a[f], y = b[f];
            if (!x || !y) return;
            for (var j = 0; j < Math.min(x.length, y.length); j++) {
              if (x[j] !== null && y[j] !== null && x[j] !== y[j]) n++;
            }
          });
          return n;
        }
        var usedE2 = {}, usedI0 = {}, usedPairs = {}, usedTrajs = [];
        function registerUsed(t) {
          if (!t || t.E2 === null || t.E2 === undefined) return;
          if (!t.s1arr || t.s1arr.length < 2 || t.s1arr[1] === null) return;
          usedE2[fmt(t.E2, 1)] = true;
          usedI0[fmt(t.I0, 2)] = true;
          usedPairs[fmt(t.E2, 1) + "/" + fmt(t.I0, 2)] = true;
          usedTrajs.push(t);
        }
        function trajClash(t) {
          var shape = trajShape(t, false), shapeM = trajShape(t, true);
          for (var j = 0; j < usedTrajs.length; j++) {
            var u = usedTrajs[j];
            if (trajShape(u, false) === shape || trajShape(u, false) === shapeM) return true;
            if (trajDiffCount(t, u) < 3) return true;
          }
          return false;
        }
        /* deterministyczny dobór pary (Δs4-3, Δs2-1): E2 = 100k/Δs4-3
           i I0 = Δs2-1/Δs4-3 przeliczają się na dokładne wartości
           z granic zakresów; wantBoth = E2 i I0 osobno niewykorzystane,
           inaczej wystarcza unikalna para (E2, I0) */
        function pickByDeltas(idx, refTest, wantBoth) {
          if (!refTest) return null;
          var k = refTest.preset.k;
          var d43lo = Math.ceil(100 * k / ranges.e2hi - 1e-9);
          var d43hi = Math.floor(100 * k / ranges.e2lo + 1e-9);
          for (var d43 = d43lo; d43 <= d43hi; d43++) {
            var e2v = 100 * k / d43, e2k = fmt(e2v, 1);
            if (wantBoth && usedE2[e2k]) continue;
            var d21lo = Math.ceil(ranges.i0lo * d43 - 1e-9);
            var d21hi = Math.floor(ranges.i0hi * d43 + 1e-9);
            for (var d21 = d21lo; d21 <= d21hi; d21++) {
              var i0v = d21 / d43, i0k = fmt(i0v, 2);
              if (wantBoth && usedI0[i0k]) continue;
              if (!wantBoth && usedPairs[e2k + "/" + i0k]) continue;
              var firstC = null;
              for (var tr = 0; tr < 24; tr++) {
                var ss = (seed + idx * 7919 + (1000 + tr) * 104729) | 0;
                var cc = generate(ss, e2v, i0v);
                if (fmt(cc.E2, 1) !== e2k || fmt(cc.I0, 2) !== i0k) continue;
                if (!firstC) firstC = cc;
                if (!trajClash(cc)) return cc;
              }
              if (firstC) return firstC;
            }
          }
          return null;
        }
        /* ostateczność przy zbyt wąskim zakresie: cele E2/I0 rozsunięte
           minimalnie — co 0,1 MPa i co 0,01 — od już zajętych wartości,
           nadal w granicach ustawionego zakresu */
        function spacedFallback(idx) {
          var usedE2vals = Object.keys(usedE2).map(function (key) { return parseNum(key, NaN); });
          var usedI0vals = Object.keys(usedI0).map(function (key) { return parseNum(key, NaN); });
          var e2pick = null, i0pick = null, v;
          for (v = ranges.e2lo; v <= ranges.e2hi + 1e-9; v += 0.1) {
            var okE = true;
            usedE2vals.forEach(function (u) { if (isFinite(u) && Math.abs(u - v) < 0.099) okE = false; });
            if (okE) { e2pick = Math.round(v * 10) / 10; break; }
          }
          if (e2pick === null) e2pick = ranges.e2lo;
          for (v = ranges.i0lo; v <= ranges.i0hi + 1e-9; v += 0.01) {
            var okI = true;
            usedI0vals.forEach(function (u) { if (isFinite(u) && Math.abs(u - v) < 0.0099) okI = false; });
            if (okI) { i0pick = Math.round(v * 100) / 100; break; }
          }
          if (i0pick === null) i0pick = ranges.i0lo;
          var firstC = null;
          for (var tr = 0; tr < 24; tr++) {
            var ss = (seed + idx * 7919 + (2000 + tr) * 104729) | 0;
            var cc = generate(ss, e2pick, i0pick);
            if (!firstC) firstC = cc;
            if (!trajClash(cc)) return cc;
          }
          return firstC;
        }
        /* najpierw rejestracja wyników badań „Zostaw" jako zajętych —
           niezależnie od ich pozycji w zestawie */
        for (var pi = 0; pi < count; pi++) {
          if (keepFlags[pi] && prevTests[pi]) registerUsed(prevTests[pi]);
        }
        var tests = [], i;
        for (i = 0; i < count; i++) {
          /* badanie zaznaczone „Zostaw": ponowne generowanie je pomija —
             poprzednie odczyty i wyniki przechodzą bez zmian (miejsce
             jak zawsze z testMarks, więc i ono zostaje) */
          if (keepFlags[i] && prevTests[i]) {
            var keptTest = prevTests[i];
            keptTest.mark = testMarks[i] || "";
            tests.push(keptTest);
            continue;
          }
          var chosen = null, bestInRange = null, bestPair = null, lastCand = null, attempt;
          for (attempt = 0; attempt < 240; attempt++) {
            var s = (seed + i * 7919 + attempt * 104729) | 0;
            var trnd = mulberry32(s ^ 0x85ebca6b);
            var E2t = (ranges.e2lo + e2m) + trnd() * ((ranges.e2hi - e2m) - (ranges.e2lo + e2m));
            var I0t = (ranges.i0lo + i0m) + trnd() * ((ranges.i0hi - i0m) - (ranges.i0lo + i0m));
            var cand = generate(s, E2t, I0t);
            lastCand = cand;
            if (!(cand.E2 >= ranges.e2lo && cand.E2 <= ranges.e2hi && cand.I0 >= ranges.i0lo && cand.I0 <= ranges.i0hi)) continue;
            if (!bestInRange) bestInRange = cand;
            var e2k = fmt(cand.E2, 1), i0k = fmt(cand.I0, 2);
            var trajOk = !trajClash(cand);
            if (!usedE2[e2k] && !usedI0[i0k] && trajOk) { chosen = cand; break; }
            if (!usedPairs[e2k + "/" + i0k] && trajOk && !bestPair) bestPair = cand;
          }
          if (!chosen) {
            chosen = pickByDeltas(i, bestInRange || lastCand, true) || bestPair ||
              pickByDeltas(i, bestInRange || lastCand, false) || spacedFallback(i) ||
              bestInRange || lastCand;
          }
          var adj = stepAdjust[i];
          if (adj) applyTargets(chosen, adj.E2, adj.I0);
          chosen.mark = testMarks[i] || "";
          tests.push(chosen);
          registerUsed(chosen);
        }
        /* po „Zeruj wartości badań": te same badania, ale z pustymi
           wartościami — odczyty etapów I–III, s1–s4, Δs i wyniki
           E1/E2/I0 jako null (rowHTML i blok wyników rysują null jako
           puste miejsce); stopnie obciążenia i struktura tabel zostają */
        if (testsCleared) {
          tests.forEach(function (t, tidx) {
            if (keepFlags[tidx]) return;
            t.blank = true;
            t.s1arr = t.s1arr.map(function () { return null; });
            t.stab1 = t.stab1.map(function () { return null; });
            t.u = t.u.map(function () { return null; });
            t.ustab = t.ustab.map(function () { return null; });
            t.uStart = null; t.uStartStab = null;
            t.s3arr = t.s3arr.map(function () { return null; });
            t.stab3 = t.stab3.map(function () { return null; });
            t.s1 = null; t.s2 = null; t.ds21 = null; t.E1 = null;
            t.s3 = null; t.s4 = null; t.ds43 = null; t.E2 = null; t.I0 = null;
          });
        }
        /* zapamiętaj wygenerowane badania: przy następnym generowaniu
           badania zaznaczone „Zostaw" zostaną wzięte stąd bez zmian */
        prevTests = tests;
        currentTests = tests;
        var sheets = sheetsWrap.querySelectorAll(".sheet");
        for (i = 0; i < totalSheets; i++) {
          renderSheet(sheets[i], tests.slice(i * 3, i * 3 + 3), i, totalSheets, i * 3 + 1);
        }
        var g = tests[0];

        /* panel wyników per badanie: treść wiersza buduje
           buildRowInfoHTML — ta sama funkcja odświeża wiersz po
           korekcie strzałkami, bez przebudowywania całego panelu */
        /* bloki wyników budowane przez DOM (nie innerHTML), żeby okienko
           „miejsce” pod wynikami każdego badania przetrwało kolejne
           renderowania i nie traciło fokusu podczas pisania */
        var rbox = document.getElementById("resultsBox");
        while (rbox.children.length > tests.length) rbox.removeChild(rbox.lastElementChild);
        tests.forEach(function (t, idx) {
          var row = rbox.children[idx];
          if (!row) {
            row = document.createElement("div");
            row.className = "trow";
            var info = document.createElement("div");
            info.className = "tinfo";
            var markLab = document.createElement("label");
            markLab.className = "mark-field";
            var mspan = document.createElement("span");
            var minp = document.createElement("input");
            minp.type = "text";
            minp.setAttribute("data-mark-idx", idx);
            minp.addEventListener("input", function (e) {
              applyKmFormatIfKm(this, e);
              var mi = Number(this.getAttribute("data-mark-idx"));
              testMarks[mi] = this.value;
              var shs = sheetsWrap.querySelectorAll(".sheet");
              var sh = shs[Math.floor(mi / 3)];
              if (sh) setCell(sh, "mj_" + (mi % 3), this.value);
            });
            markLab.appendChild(mspan);
            markLab.appendChild(minp);
            row.appendChild(info);
            row.appendChild(markLab);
            /* ptaszek „Zostaw": zaznaczone badanie nie generuje się
               na nowo — jego odczyty, wyniki i miejsce zostają bez
               zmian przy kolejnych generowaniach; stan trzymany
               w keepFlags, więc przetrwa kolejne generowania */
            var keepLab = document.createElement("label");
            keepLab.className = "keep-field";
            var kinp = document.createElement("input");
            kinp.type = "checkbox";
            kinp.setAttribute("data-keep-idx", idx);
            kinp.addEventListener("change", function () {
              keepFlags[Number(this.getAttribute("data-keep-idx"))] = this.checked;
            });
            var kspan = document.createElement("span");
            kspan.textContent = "Zostaw";
            keepLab.appendChild(kinp);
            keepLab.appendChild(kspan);
            row.appendChild(keepLab);
            rbox.appendChild(row);
          }
          row.querySelector(".tinfo").innerHTML = buildRowInfoHTML(t, idx, ranges);
          row.querySelector(".mark-field span").textContent = "miejsce";
          var curInp = row.querySelector(".mark-field input");
          if (curInp.value !== (testMarks[idx] || "")) curInp.value = testMarks[idx] || "";
          var curKeep = row.querySelector(".keep-field input");
          if (curKeep && curKeep.checked !== !!keepFlags[idx]) curKeep.checked = !!keepFlags[idx];
        });
      }

      /* strzałki korygujące E2/I0 przy wynikach badań: delegacja kliknięć
         z kontenera wyników (przyciski powstają w buildRowInfoHTML przy
         każdym renderze wiersza, więc listener jest rejestrowany raz) */
      document.getElementById("resultsBox").addEventListener("click", function (e) {
        var btn = e.target.closest ? e.target.closest("[data-step]") : null;
        if (!btn || btn.disabled) return;
        handleStep(Number(btn.getAttribute("data-idx")), btn.getAttribute("data-step"), Number(btn.getAttribute("data-dir")));
      });

      /* ===== kilometraż odcinka xx+xxx i automatyczny rozstaw badań VSS =====
         Format xx+xxx: kilometry + metry, np. 12+000, 12+050, 03+250.
         Rozstaw jak w praktyce VSS: punkty równomiernie wzdłuż odcinka,
         pierwszy i ostatni odsunięte od końców o połowę kroku,
         krok = długość odcinka / liczba badań, zaokrąglenie do pełnych metrów. */
      function parseKm(str) {
        var m = /^\s*(\d{1,3})\+(\d{1,3})\s*$/.exec(String(str || ""));
        if (!m) return null;
        var metersPart = parseInt(m[2], 10);
        if (metersPart > 999) return null;
        return parseInt(m[1], 10) * 1000 + metersPart;
      }
      function formatKm(totalMeters) {
        var t = Math.round(totalMeters);
        var km = Math.floor(t / 1000);
        var rest = t - km * 1000;
        var kms = String(km); if (kms.length < 2) kms = "0" + kms;
        var rs = String(rest); while (rs.length < 3) rs = "0" + rs;
        return kms + "+" + rs;
      }
      /* automatyczne formatowanie kilometrażu PODCZAS wpisywania:
         użytkownik wpisuje same cyfry, a po drugiej cyfrze strona sama
         dopisuje „+” (1, 2 → „12+”, potem 050 → „12+050”). Wklejenie
         gotowej wartości z „+” (albo samych cyfr) też się formatuje,
         bo formatowanie zbiera z wartości wyłącznie cyfry (maks. 5:
         2 km + 3 m). Kursor zostaje za tą samą liczbą cyfr co przed
         formatowaniem. Kasowanie „+” backspace’em nie dopisuje go od
         razu z powrotem (zdarzenie delete), żeby dało się skasować
         całe pole. Walidacja parseKm (xx+xxx) zostaje bez zmian. */
      function applyKmFormat(input, ev) {
        var raw = input.value;
        /* gotowa wartość z „+” we właściwym miejscu (np. wklejona
           „3+250” albo „12+050”) zostaje bez zmian — plus użytkownika
           ma pierwszeństwo przed podziałem 2+3 z samych cyfr */
        if (/^\d{1,3}\+\d{0,3}$/.test(raw)) return;
        var sel = (typeof input.selectionStart === "number") ? input.selectionStart : raw.length;
        var digitsBefore = (raw.slice(0, sel).match(/\d/g) || []).length;
        var digits = raw.replace(/\D/g, "").slice(0, 5);
        var isDelete = ev && ev.inputType && ev.inputType.indexOf("delete") === 0;
        var out;
        if (digits.length < 2) out = digits;
        else if (digits.length === 2) out = (isDelete && raw.indexOf("+") === -1) ? digits : digits + "+";
        else out = digits.slice(0, 2) + "+" + digits.slice(2);
        if (digitsBefore > digits.length) digitsBefore = digits.length;
        var pos;
        if (digitsBefore < 2) pos = digitsBefore;
        else if (digitsBefore === 2) pos = out.length > 2 ? 3 : 2;
        else pos = digitsBefore + 1;
        if (out !== raw) {
          input.value = out;
          try { input.setSelectionRange(pos, pos); } catch (e) {}
        }
      }
      /* pole „miejsce” jest tekstowe (może zawierać opis), więc
         formatowanie kilometrażu działa w nim tylko wtedy, gdy wpis
         składa się wyłącznie z cyfr i znaków „+” — czyli wygląda na
         wpisywany kilometraż; opis słowny zostaje nietknięty */
      function applyKmFormatIfKm(input, ev) {
        if (/^[\d+]+$/.test(input.value)) applyKmFormat(input, ev);
      }
      function readKmRange(showEmpty) {
        var sEl = document.getElementById("inKmStart");
        var eEl = document.getElementById("inKmEnd");
        var msg = document.getElementById("kmMsg");
        var sv = sEl.value.trim(), ev = eEl.value.trim();
        if (!sv && !ev && !showEmpty) { msg.hidden = true; msg.textContent = ""; return null; }
        var start = parseKm(sv), end = parseKm(ev);
        var problems = [];
        if (!sv) problems.push("podaj początek odcinka w formacie xx+xxx (np. 12+000)");
        else if (start === null) problems.push("początek odcinka ma zły format — wpisz xx+xxx (np. 12+000)");
        if (!ev) problems.push("podaj koniec odcinka w formacie xx+xxx (np. 12+500)");
        else if (end === null) problems.push("koniec odcinka ma zły format — wpisz xx+xxx (np. 12+500)");
        if (!problems.length && end <= start) problems.push("koniec odcinka musi być dalej niż początek (" + formatKm(end) + " ≤ " + formatKm(start) + ")");
        if (problems.length) {
          msg.hidden = false;
          msg.textContent = "Odcinek: " + problems.join("; ") + ".";
          return null;
        }
        msg.hidden = true; msg.textContent = "";
        return { start: start, end: end };
      }
      /* pole „Odcinek” na arkuszu (i w danych nagłówkowych) jest WYLICZANE
         z pól początku i końca odcinka w panelu: „xx+xxx - yy+yyy”
         (początek, myślnik z odstępami, koniec — oba znormalizowane
         formatKm, z zerami wiodącymi). Aktualizuje się na bieżąco przy
         każdej zmianie początku/końca i przy rozstawianiu badań.
         Gdy którekolwiek pole jest puste, ma zły format albo koniec
         nie jest dalej niż początek — pole „Odcinek” zostaje puste.
         Pole jest jednak EDYTOWALNE: gdy użytkownik wpisze lub poprawi
         je ręcznie (zdarzenie input na #f_odcinek), flaga odcinekManual
         blokuje automat — kolejne zmiany innych pól go nie nadpisują.
         Automat wraca dopiero, gdy użytkownik ponownie zmieni początek
         lub koniec odcinka (wtedy flaga jest czyszczona). */
      var odcinekManual = false;
      function updateOdcinek() {
        var f = document.getElementById("f_odcinek");
        if (!odcinekManual) {
          var start = parseKm(document.getElementById("inKmStart").value);
          var end = parseKm(document.getElementById("inKmEnd").value);
          f.value = (start !== null && end !== null && end > start)
            ? formatKm(start) + " - " + formatKm(end)
            : "";
        }
        syncHeaders();
      }
      function distributeKm() {
        var r = readKmRange(true);
        if (!r) return;
        var count = getCount();
        var len = r.end - r.start;
        var step = len / count;
        for (var i = 0; i < count; i++) {
          var pos = r.start + step / 2 + i * step;
          testMarks[i] = formatKm(pos);
        }
        render();
      }
      document.getElementById("btnKmDistribute").addEventListener("click", function () { distributeKm(); updateOdcinek(); });
      ["inKmStart", "inKmEnd"].forEach(function (id) {
        document.getElementById(id).addEventListener("input", function (e) {
          applyKmFormat(this, e);
          odcinekManual = false;
          readKmRange(false);
          updateOdcinek();
          /* automatyczne przejście do pola „Koniec odcinka”: gdy
             kilometraż początkowy jest już wpisany w całości
             (pełny format xx+xxx, czyli 5 cyfr z dopisanym „+” po
             dwóch pierwszych), fokus sam przeskakuje do kolejnego
             okienka, żeby od razu można było pisać kilometraż końcowy.
             Kasowanie (delete/backspace) nie przenosi fokusu. */
          if (id === "inKmStart" && !(e && e.inputType && e.inputType.indexOf("delete") === 0) && /^\d{2}\+\d{3}$/.test(this.value)) {
            var endEl = document.getElementById("inKmEnd");
            endEl.focus();
            try { endEl.select(); } catch (err) {}
          }
          /* automatyczne rozstawienie badań po odcinku: gdy kilometraż
             końcowy jest już wpisany w całości (pełny format xx+xxx,
             czyli ostatni znak dopisany), rozstawianie wykonuje się
             samo — tak jakby naciśnięto przycisk „Rozstaw
             automatycznie” (przycisk zostaje i działa jak dotąd).
             Kasowanie (delete/backspace) nie wywołuje rozstawiania. */
          if (id === "inKmEnd" && !(e && e.inputType && e.inputType.indexOf("delete") === 0) && /^\d{2}\+\d{3}$/.test(this.value)) {
            distributeKm();
            updateOdcinek();
          }
        });
        document.getElementById(id).addEventListener("change", function () { odcinekManual = false; readKmRange(false); updateOdcinek(); });
      });
      /* ręczna edycja pola „Odcinek” w danych nagłówkowych: od tej chwili
         automat nie nadpisuje jego wartości przy zmianach innych pól —
         aż do ponownej zmiany początku lub końca odcinka powyżej.
         (Programowe ustawienie f.value w updateOdcinek nie wywołuje
         zdarzenia input, więc automat sam siebie nie blokuje.) */
      document.getElementById("f_odcinek").addEventListener("input", function () { odcinekManual = true; });

      /* ===== powiązania pól nagłówka z drukiem ===== */
      function fillPresets() {
        var normKey = document.getElementById("inNorm").value;
        var sel = document.getElementById("inPreset");
        sel.innerHTML = "";
        PRESETS[normKey].items.forEach(function (p, idx) {
          var o = document.createElement("option");
          o.value = idx; o.textContent = p.name;
          sel.appendChild(o);
        });
        sel.value = normKey === "id3" ? "1" : "1";
      }
      /* daty: pola typu date (kalendarz) — na arkuszu pokazywane po polsku dd.mm.rrrr */
      function fmtDatePL(v) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || "");
        return m ? m[3] + "." + m[2] + "." + m[1] : (v || "");
      }
      function todayISO() {
        var d = new Date();
        function p(n) { return (n < 10 ? "0" : "") + n; }
        return d.getFullYear() + "-" + p(d.getMonth() + 1) + "-" + p(d.getDate());
      }
      function syncHeaders() {
        document.querySelectorAll("[data-bind]").forEach(function (el) {
          var targets = document.querySelectorAll("[id=\"" + el.getAttribute("data-bind") + "\"]");
          var val = el.type === "date" ? fmtDatePL(el.value) : el.value;
          targets.forEach(function (t) { t.textContent = val; });
        });
      }
      document.querySelectorAll("[data-bind]").forEach(function (el) {
        el.addEventListener("input", function () { syncHeaders(); render(); });
        el.addEventListener("change", function () { syncHeaders(); render(); });
      });
      ["inE2from", "inE2to", "inI0from", "inI0to", "inPreset", "inCount"].forEach(function (id) {
        document.getElementById(id).addEventListener("input", function () { clearCellOverrides(); render(); });
        document.getElementById(id).addEventListener("change", function () { clearCellOverrides(); render(); });
      });
      document.getElementById("inNorm").addEventListener("change", function () { clearCellOverrides(); fillPresets(); applySoilForPreset(); applyPressureForNorm(); applySuggestion(); render(); });
      document.getElementById("inSoil").addEventListener("change", function () { clearCellOverrides(); applySoil(); render(); });
      document.getElementById("inMaxP").addEventListener("change", function () { clearCellOverrides(); render(); });
      document.getElementById("inMaxP").addEventListener("input", function () { clearCellOverrides(); render(); });
      document.getElementById("inPreset").addEventListener("change", function () { clearCellOverrides(); applySoilForPreset(); applyPressureForNorm(); applySuggestion(); render(); });
      ["inVmax", "inT", "inLinia"].forEach(function (id) {
        document.getElementById(id).addEventListener("change", function () { clearCellOverrides(); applySuggestion(); render(); });
      });
      document.getElementById("btnRegen").addEventListener("click", function () {
        clearCellOverrides();
        seed = (Date.now() % 2147483647) ^ 0x9e3779b9;
        render();
      });

      /* ===== zerowanie wartości badań (przycisk w sekcji generowania) =====
         Jedno kliknięcie, bez potwierdzenia: kasuje ręczne poprawki na
         arkuszu, pola „miejsce" badań, zaznaczenia „Zostaw" i wszystkie
         wygenerowane wartości
         (testsCleared — render rysuje puste miejsca w tabelach etapów
         I–III i w bloku wyników). Struktura arkusza, etykiety stopni
         i dane nagłówkowe zostają bez zmian; wartości można potem
         wpisać ręcznie na arkuszu albo wygenerować od nowa. */
      document.getElementById("btnClearTests").addEventListener("click", function () {
        keepFlags = [];
        clearCellOverrides();
        testsCleared = true;
        testMarks = [];
        render();
      });

      /* ===== zerowanie danych nagłówkowych (przycisk na dole panelu) =====
         Jedno kliknięcie, bez potwierdzenia: pola danych wracają do
         stanu świeżo otwartej strony — pola użytkownika puste,
         zleceniodawca PORR, inwestycja LK104, daty = dziś, rodzaj
         mater. jak z automatu gruntu; czyszczone są też pola początku
         i końca odcinka (a z nimi wyliczane pole „Odcinek"). Wartości
         badań (odczyty i wyniki) zostają bez zmian. */
      document.getElementById("btnClearData").addEventListener("click", function () {
        document.querySelectorAll("[data-bind]").forEach(function (el) {
          el.value = el.defaultValue || "";
        });
        var today = todayISO();
        document.getElementById("f_data").value = today;
        document.getElementById("f_datazak").value = today;
        var soil = SOILS[Number(document.getElementById("inSoil").value) || 0] || SOILS[0];
        document.getElementById("f_rodzaj").value = soil.name;
        document.getElementById("inKmStart").value = "";
        document.getElementById("inKmEnd").value = "";
        var msg = document.getElementById("kmMsg");
        msg.hidden = true; msg.textContent = "";
        odcinekManual = false;
        updateOdcinek();
        render();
      });

      /* ===== sekcja „Wymagania, uwagi i podpisy" — rozwijana =====
         Domyślnie zwinięta (atrybut hidden na #wymBody w HTML);
         kliknięcie nagłówka-przycisku pokazuje albo ukrywa jej pola
         i ustawia aria-expanded. Zwinięcie tylko ukrywa pola — ich
         wartości zostają w formularzu i nadal trafiają na arkusz,
         bo powiązania data-bind działają niezależnie od widoczności.
         Stan rozwinięcia nie jest nigdzie zapisywany, więc po
         odświeżeniu strony sekcja wraca do zwiniętej. */
      var btnToggleWym = document.getElementById("btnToggleWym");
      var wymBody = document.getElementById("wymBody");
      btnToggleWym.addEventListener("click", function () {
        var expanded = btnToggleWym.getAttribute("aria-expanded") === "true";
        btnToggleWym.setAttribute("aria-expanded", expanded ? "false" : "true");
        wymBody.hidden = expanded;
      });

      /* ===== sekcja „Parametry Id-3" — rozwijana =====
         Ten sam mechanizm co sekcja wymagań powyżej: domyślnie zwinięta
         (atrybut hidden na #id3Box w HTML); kliknięcie nagłówka-przycisku
         rozwija albo zwija pola vmax / T / rodzaju linii jednym
         kliknięciem i ustawia aria-expanded. Zwinięcie tylko ukrywa
         pola — ustawione wartości zostają w formularzu i nadal działają
         w applySuggestion() przy obliczaniu podpowiedzi E2 dla Id-3.
         Dodatkowo cała sekcja (z nagłówkiem) jest ukrywana przy normie
         drogowej PN-S-02205 — patrz applySuggestion(). */
      var btnToggleId3 = document.getElementById("btnToggleId3");
      var id3Box = document.getElementById("id3Box");
      btnToggleId3.addEventListener("click", function () {
        var expanded = btnToggleId3.getAttribute("aria-expanded") === "true";
        btnToggleId3.setAttribute("aria-expanded", expanded ? "false" : "true");
        id3Box.hidden = expanded;
      });

      /* ===== druk / PDF: tylko arkusze, jeden arkusz (3 badania) na stronę A4 ===== */
      document.getElementById("btnPrint").addEventListener("click", function () {
        document.body.classList.add("print-view");
      });
      document.getElementById("btnExitPrint").addEventListener("click", function () {
        document.body.classList.remove("print-view");
      });
      window.addEventListener("afterprint", function () {
        document.body.classList.remove("print-view");
      });

      /* ===== motyw jasny / ciemny STRONY (panel + tło podglądu) =====
         Arkusz dziennika (.sheet) ma białe tło i czarny tekst na sztywno,
         więc motyw go nie zmienia, a wydruk zawsze jest na białym.
         Wybór zapisywany w localStorage (klucz vss-theme); bez zapisanego
         wyboru strona podąża za ustawieniem systemowym. Wczesny skrypt
         w <head> ustawia data-theme przed renderem, żeby nie było błysku. */
      var btnThemeLight = document.getElementById("btnThemeLight");
      var btnThemeDark = document.getElementById("btnThemeDark");
      function effectiveTheme() {
        var attr = document.documentElement.getAttribute("data-theme");
        if (attr === "light" || attr === "dark") return attr;
        return window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
      }
      function syncThemeButtons() {
        var t = effectiveTheme();
        btnThemeLight.setAttribute("aria-pressed", t === "light" ? "true" : "false");
        btnThemeDark.setAttribute("aria-pressed", t === "dark" ? "true" : "false");
      }
      function setTheme(theme) {
        document.documentElement.setAttribute("data-theme", theme);
        try { localStorage.setItem("vss-theme", theme); } catch (e) {}
        syncThemeButtons();
      }
      btnThemeLight.addEventListener("click", function () { setTheme("light"); });
      btnThemeDark.addEventListener("click", function () { setTheme("dark"); });
      if (window.matchMedia) {
        var themeMq = window.matchMedia("(prefers-color-scheme: dark)");
        if (themeMq.addEventListener) {
          themeMq.addEventListener("change", function () {
            var saved = null;
            try { saved = localStorage.getItem("vss-theme"); } catch (e) {}
            if (saved !== "light" && saved !== "dark") syncThemeButtons();
          });
        }
      }
      syncThemeButtons();

      /* domyślna data: dziś (dzień otwarcia strony) — dla daty pomiaru i daty zak. bad.;
         obie można zmienić kalendarzem w panelu */
      (function () {
        var today = todayISO();
        ["f_data", "f_datazak"].forEach(function (id) {
          var el = document.getElementById(id);
          if (el && !el.value) el.value = today;
        });
      })();
      fillPresets();
      buildSoilAndPressure();
      applySoilForPreset();
      applyPressureForNorm();
      applySuggestion();
      /* wartości startowe przy otwarciu strony (ustalenie Michała):
         zakres E2 80–100 MPa i liczba badań 2 (wybrana w HTML) —
         ustawiane PO podpowiedzi normy powyżej, żeby to one były
         bieżącymi wartościami pól przy otwarciu, a pierwszy render
         poniżej generuje arkusz od razu z tymi ustawieniami
         (2 badania, E2 w zakresie 80–100). Kolejne zmiany normy,
         podłoża itd. działają jak dotychczas (podpowiedzi zakresów
         i automat ciśnienia przeliczają się na nowo). */
      setRangeInputs(80, 100, null, null);
      syncHeaders();
      updateOdcinek();
      render();
    </script>
  </body>
</html>
