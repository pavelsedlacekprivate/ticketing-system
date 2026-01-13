# Ticketing System - Project Context

## Tým
- **Product Owner:** PS
- **Architekt/Konzultant:** Claude (claude.ai chat)
- **Vývojář:** Claude Code (terminál)

## Workflow
1. PS + Claude (chat) = plánování, návrhy, konzultace
2. PS kopíruje zadání do Claude Code
3. Claude Code implementuje
4. PS reportuje výsledky zpět do chatu

## Aktuální stav
- **Datum poslední aktualizace:** 2026-01-13
- **Stav:** MVP funkční
- **Databáze:** SQLite (10 tabulek)
- **Framework:** Laravel 11 + Filament 3 + Livewire 3

### Funkční moduly:
- Filament Admin panel (`/admin`) - správa ticketů, uživatelů, firem, typů práce
- Klientský portál (`/dashboard`) - seznam ticketů, detail, komentáře
- Vytváření poptávek (`/inquiry/create`) - formulář s přílohami
- Workflow: poptávka → převzetí garantem → přidání realizátorů → odhady → schválení klientem
- Role: admin, garant, realizator, client

### Testovací účty:
- admin@ticketing.test / password
- garant@ticketing.test / password
- jan.novak@testfirma.cz / password (klient)

## Historie rozhodnutí
- 2026-01-13: Role změněny z (client, developer, admin) na (client, garant, realizator, admin)
- 2026-01-13: SQLite jako databáze pro vývoj (původní migrace počítala s MySQL)
- 2026-01-13: Attachment a Estimate modely mají `$timestamps = false`, `created_at` se nastavuje manuálně

## Známé problémy
- Žádné aktuálně hlášené

## Další kroky
- E-mailové notifikace
- Urgence/připomínky
- Export dat
- Produkční nasazení (MySQL)
