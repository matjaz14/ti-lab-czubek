const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function (){
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', otwarte);
});

menu.querySelectorAll('a').forEach(function (link){
    link.addEventListener('click', function () {
        menu.classList.remove('menu--open');
        przycisk.setAttribute('aria-expanded', false);
    });
});

const statusInfo = document.querySelector('#status');
const tabelaCennika = document.querySelector('#cennik tbody');

function pokazTabele(uslugi) {
    tabelaCennika.replaceChildren();

    uslugi.forEach(function (usluga) {
        const wiersz = document.createElement('tr');

        const komorkaNazwa = document.createElement('td');
        komorkaNazwa.textContent = usluga.nazwa;

        const komorkaCena = document.createElement('td');
        komorkaCena.className = 'num';
        komorkaCena.textContent = usluga.cena + ' zł';

        wiersz.append(komorkaNazwa, komorkaCena);
        tabelaCennika.append(wiersz);
    });
}

async function wczytajUslugi() {
    try {
        const odpowiedz = await fetch('api.php');                        // 1. wyślij i poczekaj
        if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);  // 2. ok = 200–299
        pokazTabele(await odpowiedz.json());                             // 3. JSON → tablica, 4. narysuj
        statusInfo.textContent = '';
    } catch (blad) {
        statusInfo.textContent = 'Nie udało się wczytać cennika.';
    }
}

wczytajUslugi();
