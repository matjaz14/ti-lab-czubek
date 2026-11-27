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

// --- Lab 4: cennik z API, filtr i wykres ---
const statusInfo = document.querySelector('#status');
const tabelaCennika = document.querySelector('#cennik tbody');
const poleMax = document.querySelector('#max');
const wykres = document.querySelector('#wykres');
const SVG_NS = 'http://www.w3.org/2000/svg';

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

function elementSvg(nazwa, atrybuty) {
    const el = document.createElementNS(SVG_NS, nazwa);   
    for (const [klucz, wartosc] of Object.entries(atrybuty)) {
        el.setAttribute(klucz, wartosc);
    }
    return el;
}

function rysujWykres(uslugi) {
    wykres.replaceChildren();
    wykres.setAttribute('viewBox', '0 0 520 ' + Math.max(uslugi.length, 1) * 40);

    const najwieksza = Math.max(1, ...uslugi.map(u => u.popularnosc));

    uslugi.forEach(function (usluga, i) {
        const y = i * 40;
        const dlugosc = usluga.popularnosc / najwieksza * 260;

        const etykieta = elementSvg('text', {
            x: 170, y: y + 19, 'text-anchor': 'end', class: 'wykres__tekst'
        });
        etykieta.textContent = usluga.nazwa.length > 22
            ? usluga.nazwa.slice(0, 21) + '…'
            : usluga.nazwa;

        const pasek = elementSvg('rect', {
            x: 180, y: y, width: dlugosc, height: 28, rx: 4, class: 'wykres__pasek'
        });

        const liczba = elementSvg('text', {
            x: 180 + dlugosc + 8, y: y + 19, class: 'wykres__tekst'
        });
        liczba.textContent = usluga.popularnosc;

        wykres.append(etykieta, pasek, liczba);
    });
}

async function wczytajUslugi(max = '') {
    const adres = max === ''
        ? 'api.php'
        : 'api.php?max=' + encodeURIComponent(max);

    try {
        const odpowiedz = await fetch(adres);                            
        if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);  
        const uslugi = await odpowiedz.json();                           
        pokazTabele(uslugi);                                            
        rysujWykres(uslugi);
        statusInfo.textContent = uslugi.length === 0 ? 'Brak usług w tej cenie.' : '';
    } catch (blad) {
        statusInfo.textContent = 'Nie udało się wczytać cennika.';
    }
}

// debounce: czekamy 300 ms 
let opoznienie;

poleMax.addEventListener('input', function () {
    clearTimeout(opoznienie);                       
    opoznienie = setTimeout(function () {
        wczytajUslugi(poleMax.value.trim());        
    }, 300);
});

wczytajUslugi();
