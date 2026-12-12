const formularz = document.querySelector('#formularz-dodaj');
const tabela = document.querySelector('#tabela-uslug');
const komunikat = document.querySelector('#komunikat');

function pokazKomunikat(tekst, typ) {
    komunikat.className = 'alert alert-' + typ;
    komunikat.textContent = tekst;
}

function ukryjInput(nazwa, wartosc) {
    const pole = document.createElement('input');
    pole.type = 'hidden';
    pole.name = nazwa;
    pole.value = wartosc;
    return pole;
}

// tekst tylko dla czytników ekranu: "Edytuj usługę X" zamiast samego "Edytuj"
function opisDlaCzytnika(nazwaUslugi) {
    const opis = document.createElement('span');
    opis.className = 'visually-hidden';
    opis.textContent = ' usługę ' + nazwaUslugi;
    return opis;
}

function dopiszWiersz(usluga) {
    const wiersz = document.createElement('tr');

    const komorkaNazwa = document.createElement('td');
    komorkaNazwa.textContent = usluga.nazwa;

    const komorkaCena = document.createElement('td');
    komorkaCena.className = 'text-end';
    komorkaCena.textContent = usluga.cena + ' zł';

    const komorkaAkcje = document.createElement('td');
    komorkaAkcje.className = 'text-end';

    const akcje = document.createElement('div');
    akcje.className = 'd-inline-flex gap-2';

    const linkEdytuj = document.createElement('a');
    linkEdytuj.className = 'btn btn-sm btn-outline-secondary';
    linkEdytuj.href = 'edytuj.php?id=' + encodeURIComponent(usluga.id);
    linkEdytuj.append('Edytuj', opisDlaCzytnika(usluga.nazwa));

    const formUsun = document.createElement('form');
    formUsun.method = 'post';
    formUsun.className = 'd-inline';

    const przyciskUsun = document.createElement('button');
    przyciskUsun.className = 'btn btn-sm btn-outline-danger';
    przyciskUsun.append('Usuń', opisDlaCzytnika(usluga.nazwa));

    formUsun.append(ukryjInput('akcja', 'usun'), ukryjInput('id', usluga.id), przyciskUsun);
    akcje.append(linkEdytuj, formUsun);
    komorkaAkcje.append(akcje);

    wiersz.append(komorkaNazwa, komorkaCena, komorkaAkcje);
    tabela.append(wiersz);
}

formularz.addEventListener('submit', async function (event) {
    event.preventDefault();                       // zatrzymaj zwykłe wysłanie formularza

    const nazwa = formularz.elements.nazwa.value.trim();
    const cena = Number(formularz.elements.cena.value);
    const przycisk = formularz.querySelector('button');
    przycisk.disabled = true;

    try {
        const odpowiedz = await fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nazwa, cena }),
        });

        if (odpowiedz.status === 201) {
            dopiszWiersz(await odpowiedz.json());
            formularz.reset();
            formularz.elements.nazwa.focus();
            pokazKomunikat('Usługa dodana.', 'success');
        } else if (odpowiedz.status === 401) {
            pokazKomunikat('Sesja wygasła. Zaloguj się ponownie.', 'warning');
        } else {
            const dane = await odpowiedz.json().catch(function () { return {}; });
            pokazKomunikat(dane.blad || 'Błąd serwera (HTTP ' + odpowiedz.status + ').', 'danger');
        }
    } catch (blad) {
        pokazKomunikat('Nie udało się połączyć z serwerem.', 'danger');
    } finally {
        przycisk.disabled = false;
    }
});