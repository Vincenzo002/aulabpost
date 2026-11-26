# AulabPost 📰

Piattaforma editoriale online sviluppata in **Laravel** come progetto di gruppo durante il corso Web Developer di [Aulab](https://aulab.it).

Gli utenti possono leggere e cercare articoli; i redattori scrivono e pubblicano contenuti, i revisori li approvano prima della pubblicazione e gli amministratori gestiscono ruoli, categorie e tag.

## Funzionalità

- **Registrazione e login** con Laravel Fortify
- **Articoli** con titolo, sottotitolo, testo, immagine di copertina, categoria e tag
- **Ricerca full-text** degli articoli con Laravel Scout e TNTSearch
- **Filtri** per categoria e per autore
- **Sistema a ruoli** con middleware dedicati:
  - **Redattore**: crea, modifica ed elimina i propri articoli dalla sua dashboard
  - **Revisore**: accetta, rifiuta o rimette in revisione gli articoli inviati
  - **Amministratore**: assegna i ruoli agli utenti e gestisce categorie e tag
- **"Lavora con noi"**: form per candidarsi a un ruolo, con invio email all'amministrazione

## Tecnologie

| Back-end | Front-end | Strumenti |
|---|---|---|
| PHP 8.3 · Laravel 13 | Blade · Bootstrap 5 | Git & GitHub |
| Eloquent ORM · Migrations | Vite | Composer · npm |
| Fortify · Scout (TNTSearch) | | Claude Code |

## Avvio in locale

Requisiti: PHP 8.3+, Composer, Node.js.

```bash
git clone https://github.com/Vincenzo002/aulabpost.git
cd aulabpost

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link

npm run dev          # in un terminale
php artisan serve    # in un altro terminale
```

L'app sarà disponibile su `http://localhost:8000`.

## Team

Progetto realizzato in coppia, lavorando per user story con Git:

- **Vincenzo Piccinonna**: setup del progetto, login e validazione dei form, dashboard admin (gestione ruoli e categorie), dashboard del redattore
- **Michele Carlucci**: registrazione, creazione e salvataggio degli articoli, gestione del redattore, form "Lavora con noi" con invio email
