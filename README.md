# CMS Development Environment Exploration
Af: Sarah Eibye Nielsen

## Projektoversigt
CMS Integration (WordPress & Umbraco)
Denne README dokumenterer processen for opbygningen af dette repository, som indeholder en Headless WordPress-løsning med React samt en teknisk dokumentation af et Umbraco-setup.

### WordPress Setup
- **Lokalt miljø:** Opsat via WAMP.
- **Custom Theme:** Et moderne galleri-tema med CSS Grid.
- **Custom Plugin:** Udvidelse af Dashboard og Footer hooks.
- **Docker:** Inkluderet konfiguration til containerisering.

### Umbraco
- Guide til opsætning og sammenligning inkluderet i mappen `/Umbraco`.

Repository Struktur
WordPress/: Indeholder backend, plugins og frontend-integration.

umbraco/: Indeholder teknisk vejledning og arkitektur for Umbraco-implementeringen.

## Step-by-step setup

WordPress & React (Headless Setup)
En lokal WordPress-instans blev opsat som den primære datakilde. Målet var at adskille indholdshåndtering fra præsentationslaget.

1. WordPress Backend & Custom Logik
Mappen WordPress/ blev organiseret i fire dele:

custom-theme/: Skræddersyet tema med fokus på API-struktur.

custom-plugin/: Indeholder PHP-plugins (banner-funktionalitet og billedkomprimering).

headless-react/: Den "rene" React kildekode til lokal udvikling.

docker-headless-react/: Frontend-løsningen konfigureret til produktion via Docker.

2. Frontend Udvikling (React 19)
En headless frontend blev oprettet i WordPress/headless-react/ ved brug af Vite.

Integration: Appen blev forbundet til WordPress via VITE_WP_API_BASE.

Logik: App.jsx blev kodet til at kalde WordPress REST API, håndtere asynkron data-fetching og mappe JSON-indhold (inkl. featured images) til React-komponenter.

Lokal kørsel:

Bash
npm run dev
3. Containerisering (Docker & Nginx)
For at sikre en professionel deployment blev en Docker-version udviklet i WordPress/docker-headless-react/.

Multi-stage Build: Dockerfilen blev opbygget til først at bygge React-appen og derefter servere den via en optimeret Nginx webserver med caching.

Miljøstyring: docker-compose.yml blev konfigureret til at injicere API-stien dynamisk, hvilket gør containeren flytbar.

Build kommando:

Bash
docker compose up --build
(Bemærk: Grundet lokale ressourcekonflikter med Docker Engine er denne del primært dokumenteret som en arkitektonisk model).

Umbraco
Umbraco-delen er inkluderet som et alternativt enterprise CMS-setup i mappen umbraco/.

Projektstruktur: Baseret på .NET SDK og Umbraco 9 skabeloner.

Database: Konfigureret til at køre MSSQL via en Docker-container for at sikre konsistent datastyring.

Setup: Dokumenteret proces for dotnet run workflow, herunder konfiguration af appsettings.json til database-forbindelse.

Erfaring: Implementeringen trækker på professionel erfaring med Umbraco og Drupal for at evaluere forskelle i arkitektur og dataintegritet.

Refleksion & Noter
Workflow: Projektet demonstrerer overgangen fra traditionel CMS-udvikling til en moderne headless arkitektur.

Fleksibilitet: Ved at bruge WordPress til hurtig eksekvering og Docker til deployment, er løsningen skalerbar.

Teknisk evaluering: Rapporten i dette repository indeholder en vægtet matrix, der sammenligner WordPress, Umbraco og Drupal baseret på erhvervsmæssig erfaring med platformene.

Dette dokument fungerer som en log over de valg og metoder, der er brugt i projektet.