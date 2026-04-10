Umbraco 9 (Headless Setup)

Vejledningen herunder følger det specifikke workflow for Umbraco 9. Grundet systemkonflikter med Docker Desktop (WSL2 Engine), som forhindrede SQL Server-containeren i at starte korrekt, er denne del af opgaven dokumenteret teknisk fremfor i et kørende live-miljø. Arkitekturen er dog forberedt i overensstemmelse med de angivne standarder.

Denne vejledning beskriver den tekniske proces for opsætning af Umbraco 9 ved brug af .NET SDK, Docker og SQL Server.

Denne guide beskriver processen for at opsætte Umbraco som en Headless CMS-løsning. Grundet lokale infrastruktur-begrænsninger (Docker Engine konflikter) er denne del dokumenteret som en teknisk implementeringsguide.

1. Forudsætninger

Følgende software skal være installeret:

Docker Desktop (Skal køre under hele processen)
----------------------------------------------
.NET Core SDK
----------------------------------------------

Visual Studio Code med MSSQL-udvidelsen

Bekræft .NET installationen:
----------------------------------------------
dotnet --info
----------------------------------------------

2. Opret nyt Umbraco-projekt

Installer skabeloner:
----------------------------------------------

dotnet new -i Umbraco.Templates
Opret projektmappe og naviger ind i den:

----------------------------------------------
mkdir <projektnavn>
cd <projektnavn>
Opret selve projektet:

-----------------------------------------------
dotnet new umbraco --name <projektnavn>
cd <projektnavn>

Kør projektet for at verificere (notér localhost URL):

-----------------------------------------------
dotnet run
----------------------------------------------

3. Opsætning af Database via Docker

For at køre en lokal SQL Server-instans benyttes følgende kommando:

-----------------------------------------------
docker run -e "ACCEPT_EULA=Y" -e "SA_PASSWORD=Password1234!" -p 1433:1433 -d mcr.microsoft.com/mssql/server:2019-latest
Opret databasen i VS Code:
Tilslut til SQL Server (localhost, bruger: sa, password: Password1234!).
----------------------------------------------

Kør følgende query for at oprette databasen til Umbraco:

----------------------------------------------
SQL
CREATE DATABASE umbraco;
----------------------------------------------

4. Konfiguration af Connection Strings

For at forbinde Umbraco med SQL Server-containeren skal appsettings.json og appsettings.Development.json opdateres med den korrekte DSN:

Connection String format:
----------------------------------------------
JSON
"ConnectionStrings": {
  "umbracoDbDSN": "Server=localhost;Database=umbraco;User Id=sa;Password=Password1234!;TrustServerCertificate=True;Encrypt=True;"
}
----------------------------------------------

5. Installation og HTTPS

Hvis browseren melder fejl om HTTPS-certifikater, køres følgende for at stole på certifikatet:

-----------------------------------------------
dotnet dev-certs https --trust
-----------------------------------------------

Kør derefter dotnet run igen og gennemfør installationen via browseren.

6. Docker Compose & Publicering

For at køre hele miljøet samlet benyttes:

-----------------------------------------------
docker-compose up
-----------------------------------------------

For at pushe projektet til Docker Hub:
----------------------------------------------
Byg image: docker build -t brugernavn/projektnavn

Push image: docker push brugernavn/projektnavn
----------------------------------------------