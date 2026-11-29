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

function dopiszWiersz(usluga) {
    const wiersz = document.createElement('tr');

    const komorkaNazwa = document.createElement('td');
    komorkaNazwa.textContent = usluga.nazwa;

    const komorkaCena = document.createElement('td');
    komorkaCena.className = 'text-end';
    komorkaCena.textContent = usluga.cena + ' zł';

    const komorkaAkcje = document.createElement('td');
    komorkaAkcje.className = 'text-end';

    const formUsun = document.createElement('form');
    formUsun.method = 'post';
    formUsun.className = 'd-inline';

    const przyciskUsun = document.createElement('button');
    przyciskUsun.className = 'btn btn-sm btn-outline-danger';
    przyciskUsun.textContent = 'Usuń';

    formUsun.append(ukryjInput('akcja', 'usun'), ukryjInput('id', usluga.id), przyciskUsun);
    komorkaAkcje.append(formUsun);

    wiersz.append(komorkaNazwa, komorkaCena, komorkaAkcje);
    tabela.append(wiersz);
}

formularz.addEventListener('submit', async function (event) {
    event.preventDefault();                       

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