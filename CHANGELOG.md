# Changelog - Cookie Roz

Toate schimbările notabile pentru proiectul Cookie Roz vor fi documentate în acest fișier.

## [1.3.0] - 2026-06-06
### Adăugat
- Opțiune nouă "Pozitie Top SVG (px)" în setările generale pentru a ajusta poziția verticală a pictogramei SVG din banner și a butonului de setări.

### Modificat
- Îmbunătățit persistența cookie-ului de consimțământ prin adăugarea atributelor `SameSite=Lax` și `Secure` (pentru HTTPS).
- Asigurat utilizarea consecventă a `path=/` pentru toate cookie-urile setate de modul.
- Optimizat logica de afișare a bannerului și a butonului de setări pentru a preveni problemele de vizibilitate în timpul animațiilor.

## [1.2.2] - 2026-05-31
### Modificat
- S-au adăugat cheile de evenimente Google Analytics lângă etichetele din secțiunea "Evenimente de Trackuit" pentru o configurare mai ușoară.

## [1.2.1] - 2026-05-31
### Adăugat
- Text informativ sub setarea de z-index pentru a ghida utilizatorul în alegerea unei valori corecte.

## [1.2.0] - 2026-05-31
### Adăugat
- Posibilitatea de a activa/dezactiva log-urile din consola browserului printr-o setare în admin.

### Modificat
- Actualizat exemplul de cod de conversii pentru a respecta setarea "Debug Console".
- Îmbunătățit funcția de tracking pentru a condiționa log-urile de starea setării de debug.

## [1.1.0] - 2026-05-31
### Adăugat
- Opțiune în setări pentru a afișa/ascunde textul de suport "Dezvoltat de Astronautul Roz".
- Fișier `CHANGELOG.md` pentru evidența versiunilor.
- Fișier `README.md` cu detalii despre funcționalitățile proiectului.

### Modificat
- Actualizat banner-ul de consimțământ pentru a include textul de suport detaliat.
- Îmbunătățit interfața de administrare cu noua setare de vizibilitate.

## [1.0.0] - 2026-03-15
### Adăugat
- Lansare inițială a modulului Cookie Roz.
- Gestionare consimțământ GTM (Google Consent Mode v2).
- Integrare Google Analytics 4 (gtag.js).
- Tracking pentru evenimente E-commerce (WooCommerce).
- Suport pentru Meta Pixel (evenimente standard și custom).
- Zonă de administrare cu tab-uri pentru configurare ușoară.
