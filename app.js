
// Obsługa menu mobilnego

const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

if (przycisk && menu) {
    przycisk.addEventListener('click', function () {
        const otwarte = menu.classList.toggle('menu--open');
        przycisk.setAttribute('aria-expanded', String(otwarte));
    });
}

// LAB 4 - Cennik i filtr

const statusInfo = document.getElementById('status');
const tabelaCennika = document.getElementById('cennik-body');
const poleMax = document.getElementById('max');
const wykres = document.getElementById('wykres');

function pokazTabele(uslugi) {
    tabelaCennika.replaceChildren();

    uslugi.forEach(function (usluga) {
        const tr = document.createElement('tr');

        const nazwa = document.createElement('td');
        nazwa.textContent = usluga.nazwa;

        const cena = document.createElement('td');
        cena.textContent = usluga.cena + ' zł';
        cena.classList.add('num');

        tr.append(nazwa, cena);
        tabelaCennika.append(tr);
    });

    statusInfo.textContent =
        'Aktualny cennik — liczba usług: ' + uslugi.length;
}

// Wykres SVG

const SVG_NS = 'http://www.w3.org/2000/svg';

function rysujWykres(uslugi) {
    wykres.replaceChildren();

    wykres.setAttribute(
        'viewBox',
        '0 0 600 ' + Math.max(50, uslugi.length * 65)
    );

    const najwieksza = Math.max(
        1, ...uslugi.map(u => u.popularnosc)
    );

    uslugi.forEach(function (usluga, i) {
        const y = i * 65;

        const nazwa = document.createElementNS(SVG_NS, 'text');
        nazwa.setAttribute('x', 5);
        nazwa.setAttribute('y', y + 18);
        nazwa.setAttribute('fill', '#ffffff');
        nazwa.setAttribute('font-size', 16);
        nazwa.textContent = usluga.nazwa;

        const pasek = document.createElementNS(SVG_NS, 'rect');
        pasek.setAttribute('x', 5);
        pasek.setAttribute('y', y + 27);
        pasek.setAttribute(
            'width',
            usluga.popularnosc / najwieksza * 530
        );
        pasek.setAttribute('height', 23);
        pasek.setAttribute('rx', 5);
        pasek.setAttribute('fill', '#b7f34c');

        const liczba = document.createElementNS(SVG_NS, 'text');
        liczba.setAttribute('x', 590);
        liczba.setAttribute('y', y + 44);
        liczba.setAttribute('fill', '#b7f34c');
        liczba.setAttribute('text-anchor', 'end');
        liczba.textContent = usluga.popularnosc;

        wykres.append(nazwa, pasek, liczba);
    });
}

// Pobieranie danych z API

let numerZapytania = 0;

async function wczytajUslugi(max = '') {
    const numer = ++numerZapytania;

    const adres = max === ''
        ? 'api.php'
        : 'api.php?max=' + encodeURIComponent(max);

    try {
        const odpowiedz = await fetch(adres);

        if (!odpowiedz.ok) {
            throw new Error('HTTP ' + odpowiedz.status);
        }

        const uslugi = await odpowiedz.json();

        if (numer !== numerZapytania) return;

        pokazTabele(uslugi);
        rysujWykres(uslugi);

    } catch (blad) {
        if (numer !== numerZapytania) return;

        statusInfo.textContent =
            'Nie udało się wczytać cennika.';

        console.error(blad);
    }
}

// Debounce - opóźnienie 300 ms

let opoznienie;

if (statusInfo && tabelaCennika && poleMax && wykres) {

    poleMax.addEventListener('input', function () {
        clearTimeout(opoznienie);

        opoznienie = setTimeout(function () {
            wczytajUslugi(poleMax.value.trim());
        }, 300);
    });

    wczytajUslugi();
}
