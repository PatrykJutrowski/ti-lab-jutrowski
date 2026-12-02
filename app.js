
// Obsługa menu mobilnego

const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

if (przycisk && menu) {
  przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', String(otwarte));
  });
}

// LAB 4 - Cennik pobierany z API

const statusInfo = document.getElementById('status');
const tabelaCennika = document.getElementById('cennik-body');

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

async function wczytajUslugi() {
    try {
        const odpowiedz = await fetch('api.php');

        if (!odpowiedz.ok) {
            throw new Error('HTTP ' + odpowiedz.status);
        }

        const uslugi = await odpowiedz.json();
        pokazTabele(uslugi);

    } catch (blad) {
        statusInfo.textContent =
            'Nie udało się wczytać cennika.';

        console.error(blad);
    }
}

if (statusInfo && tabelaCennika) {
    wczytajUslugi();
}
