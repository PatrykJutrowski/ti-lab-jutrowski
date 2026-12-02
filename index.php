<?php
$firma = 'Szprycha';
$rok = date('Y');
require __DIR__ . '/baza.php';

$cennik = $pdo->query(
    'SELECT nazwa, cena FROM uslugi ORDER BY cena'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Szprycha – serwis rowerowy w Bydgoszczy. Przeglądy, naprawy, regulacje i wymiana dętek.">
<title>Szprycha | Serwis rowerowy Bydgoszcz</title><link rel="stylesheet" href="style.css">
<script src="app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#tresc">Przejdź do treści</a>
<header class="site-header"><div class="container header-inner"><a class="logo" href="index.html">szprycha<span class="logo-mark">.</span></a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-glowne">☰ Menu</button>
<nav class="menu" id="menu-glowne" aria-label="Nawigacja główna"><a href="#uslugi" >Usługi</a><a href="#cennik">Cennik</a><a href="o-nas.html">O nas</a><a href="#kontakt">Kontakt</a><a class="nav-cta" href="kontakt.html">Umów serwis ↗</a></nav></div></header>
<main id="tresc">
<section class="hero"><div class="container hero-grid"><div><p class="eyebrow">BYDGOSZCZ · SERWIS ROWEROWY</p><h1>Twój rower.<br>Nasza <strong>pasja.</strong></h1><p>Od drobnej regulacji po pełny przegląd. Przywracamy rowerom formę, żeby każda trasa była czystą przyjemnością.</p><div class="actions"><a class="btn btn-primary" href="kontakt.html">Umów wizytę ↗</a><a class="btn btn-outline" href="#uslugi">Poznaj usługi ↓</a></div></div><div class="hero-art" role="img" aria-label="Dekoracyjna ilustracja roweru"><span class="bike-icon" aria-hidden="true">🚲</span><span class="hero-stamp">DOBRA JAZDA ZACZYNA SIĘ TUTAJ</span></div></div></section>
<div class="trust-strip"><div class="container trust-inner"><span>✓ Przejrzysty cennik</span><span>✓ Fachowa pomoc</span><span>✓ Serwis dla każdego roweru</span></div></div>
<section id="uslugi" class="section"><div class="container"><div class="section-heading"><p class="eyebrow">CO ROBIMY</p><h2>Serwis, na którym możesz polegać.</h2><p>Trzy najpopularniejsze usługi. Więcej możliwości znajdziesz na podstronie usług.</p></div><div class="cards"><article class="card"><div class="card__icon" aria-hidden="true">🔧</div><h3>Przegląd roweru</h3><p>Kontrola hamulców, przerzutek i ogólnego stanu technicznego.</p><p class="card__price">od 120 zł</p></article><article class="card card--highlight"><p class="card__badge">★ Najczęściej wybierane</p><div class="card__icon" aria-hidden="true">⚙️</div><h3>Regulacja przerzutek</h3><p>Precyzyjne ustawienie napędu i płynna zmiana biegów.</p><p class="card__price">od 60 zł</p></article><article class="card"><div class="card__icon" aria-hidden="true">🛞</div><h3>Wymiana dętki</h3><p>Wymiana przebitej dętki i sprawdzenie stanu opony.</p><p class="card__price">od 40 zł</p></article></div><div class="actions"><a class="btn btn-primary" href="uslugi.html">Wszystkie usługi ↗</a></div></div></section>
<section id="cennik" class="section dark-section"><div class="container"><div class="section-heading"><p class="eyebrow">BEZ NIESPODZIANEK</p><h2>Prosty cennik.</h2><p class="lead">Wiesz, za co płacisz. Ostateczną cenę potwierdzamy po ocenie roweru.</p></div>
<div class="filtr-cennika">
    <label for="max">Maksymalna cena (zł)</label>
    <input type="number" id="max" min="0" step="1"
           placeholder="Wszystkie ceny">
</div>
<p id="status" role="status">Wczytywanie cennika...</p>
<div class="price-panel"><table><thead><tr><th scope="col">Usługa</th><th scope="col" class="num">Cena od</th></tr></thead><tbody id="cennik-body"><?php foreach ($cennik as $usluga): ?>
        <tr>
            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
            <td class="num"><?= $usluga['cena'] ?> zł</td>
        </tr>
    <?php endforeach; ?>
</tbody></table></div>

<div class="panel-wykresu">
    <h3>Popularność usług</h3>
    <p>Przykładowe dane serwisu</p>
    <svg id="wykres" role="img"
         aria-label="Wykres popularności usług"></svg>
</div>

</div></section>
<section class="section"><div class="container"><div class="section-heading"><p class="eyebrow">DLACZEGO SZPRYCHA</p><h2>Dbamy o każdy detal.</h2></div><div class="feature-grid"><article class="feature"><div class="feature-icon" aria-hidden="true">🛠️</div><h3>Rzetelna diagnoza</h3><p>Najpierw sprawdzamy, co naprawdę wymaga naprawy.</p></article><article class="feature"><div class="feature-icon" aria-hidden="true">💬</div><h3>Jasna komunikacja</h3><p>Wyjaśniamy zakres prac i orientacyjne koszty.</p></article><article class="feature"><div class="feature-icon" aria-hidden="true">🚴</div><h3>Radość z jazdy</h3><p>Chcemy, żeby Twój rower był gotowy na kolejne kilometry.</p></article></div></div></section>
<section class="cta-band"><div class="container cta-inner"><div><p class="eyebrow">CZAS NA SERWIS?</p><h2>Wracaj na trasę.</h2></div><a class="btn" href="kontakt.html">Skontaktuj się ↗</a></div></section>
</main>
<footer id="kontakt" class="site-footer"><div class="container"><div class="footer-grid"><div>
<a class="logo" href="index.html">
  <svg
    viewBox="0 0 120 64"
    width="72"
    height="38"
    role="img"
    aria-labelledby="logo-tytul"
    xmlns="http://www.w3.org/2000/svg"
  >
    <title id="logo-tytul">Rower — logo Szprycha</title>

    <circle cx="28" cy="43" r="18"
      fill="none" stroke="#b7f34c" stroke-width="4" />

    <circle cx="92" cy="43" r="18"
      fill="none" stroke="#b7f34c" stroke-width="4" />

    <path
      d="M28 43 L47 15 L63 43 L28 43
         M47 15 L79 15 L92 43 L63 43 L79 15"
      fill="none"
      stroke="#b7f34c"
      stroke-width="3.5"
      stroke-linejoin="round"
    />
  </svg>
  <span>szprycha<span class="logo-mark">.</span></span>
</a>
<p>Fikcyjna pracownia rowerowa w Bydgoszczy.<br>Mały serwis, wielka pasja do dwóch kółek.</p></div><div><h3>Na skróty</h3><p><a href="uslugi.html">Usługi</a></p><p><a href="#cennik">Cennik</a></p><p><a href="o-nas.html">O nas</a></p></div><div><h3>Kontakt</h3><address class="footer-address"><p>ul. Rowerowa 12, 85-001 Bydgoszcz</p><p><a href="tel:+48500100200">500 100 200</a></p><p><a href="mailto:kontakt@szprycha.pl">kontakt@szprycha.pl</a></p></address></div></div><div class="footer-bottom">&copy; <?= $rok ?> <?= htmlspecialchars($firma) ?>. Projekt edukacyjny — firma i dane kontaktowe są fikcyjne.</div></div></footer>
</body></html>
