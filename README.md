# Virtuālā garderobe
Virtuālā garderobe ir sistēma, kurā iespējams pievienot apģērbus, tērpus un kalendāra ierakstus, nepieciešamības gadījumā tos dzēst, un redzēt cik efektīvi tiek izmantota garderobe.
***
## Sistēmas palaišanas vadlīnijas
Sistēma sastāv no divām daļām – `frontend` un `backend` –, kuras nepieciešams palaist atsevišķi.
### Nepieciešamās programmas
Lai sistēmu varētu palaist ir nepieciešamas sekojošās programmas:
* PHP;
* Composer;
* Node.js un npm;
* MySQL Server;
* MySQL Workbench vai cits datubāzes pārvaldības rīks;
* Visual Studio Code vai cits koda redaktors.
### Sistēmas pirmreizējā palaišana
1. Lejupielādējiet projektu un atveriet to Visual Studio Code vai cits koda redaktora vidē.
2. Izveidojiet datu bāzi ar nosaukumu `wardrobe` MySQL vidē.
3. Terminālī atveriet `backend` mapi un instalējiet nepieciešamās pakotnes ar `composer install`.
4. Izveidojiet `.env` failu no piemēra faila ar komandu `copy .env.example .env`. Failā norādiet datubāzes pieslēgšanās datus.
5. Ģenerējiet aplikācijas atslēgu ar `php artisan key:generate` komadu.
6. Palaidiet migrācijas ar `php artisan migrate` komandu.
7. Ar komadu `php artisan serve` palaidiet `backend` daļu. Tā darbosies adresē http://localhost:8000.
8. Atveriet jaunu termināli, kurā atveriet `frontend` mapi un instalējiet nepieciešamās pakotnes ar `npm install`.
9. Ar komadu `npm run dev` palaidiet `frontend` daļu. Tā darbosies adresē http://localhost:5173.
***
## Izstrādes rīku saraksts
* Visual Studio Code;
* Vue.js;
* Vite;
* JavaScript;
* HTML;
* CSS;
* PHP;
* Laravel;
* MySQL;
* Composer;
* npm;
* Git;
* GitHub.
