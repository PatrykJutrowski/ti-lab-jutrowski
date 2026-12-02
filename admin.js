
// LAB 4 - Dodawanie uslug przez API

const formularz = document.getElementById('formularz-dodaj');
const lista = document.getElementById('lista-uslug');
const statusAdmin = document.getElementById('admin-status');

function dodajWiersz(usluga) {
    const tr = document.createElement('tr');

    const id = document.createElement('td');
    id.textContent = usluga.id;

    const nazwa = document.createElement('td');
    nazwa.textContent = usluga.nazwa;

    const cena = document.createElement('td');
    cena.textContent = usluga.cena + ' zł';

    const akcje = document.createElement('td');

    // Formularz usuwania uslugi

    const form = document.createElement('form');
    form.method = 'post';

    const poleAkcja = document.createElement('input');
    poleAkcja.type = 'hidden';
    poleAkcja.name = 'akcja';
    poleAkcja.value = 'usun';

    const poleId = document.createElement('input');
    poleId.type = 'hidden';
    poleId.name = 'id';
    poleId.value = usluga.id;

    const przycisk = document.createElement('button');
    przycisk.type = 'submit';
    przycisk.className = 'btn btn-sm btn-outline-danger';
    przycisk.textContent = 'Usuń';

    form.addEventListener('submit', function (event) {
        if (!confirm('Usunąć tę usługę?')) {
            event.preventDefault();
        }
    });

    form.append(poleAkcja, poleId, przycisk);
    akcje.append(form);

    tr.append(id, nazwa, cena, akcje);
    lista.append(tr);
}

if (formularz && lista && statusAdmin) {

    formularz.addEventListener('submit', async function (event) {

        event.preventDefault();

        const nazwa = document.getElementById('nazwa').value.trim();
        const cena = Number(document.getElementById('cena').value);
        const przycisk = formularz.querySelector('button[type="submit"]');

        przycisk.disabled = true;
        statusAdmin.textContent = 'Dodawanie usługi...';

        try {
            const odpowiedz = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nazwa, cena })
            });

            const dane = await odpowiedz.json();

            if (odpowiedz.status !== 201) {
                throw new Error(dane.blad || 'Nie udało się dodać usługi.');
            }

            dodajWiersz(dane);

            formularz.reset();

            statusAdmin.style.color = '#b7f34c';
            statusAdmin.textContent = 'Usługa została dodana.';

        } catch (blad) {

            statusAdmin.style.color = '#ff8585';
            statusAdmin.textContent = blad.message;

        } finally {

            przycisk.disabled = false;
        }
    });
}
