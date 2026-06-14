# PAwChO — Stack LEMP + phpMyAdmin (wersja z secrets)

Aplikacja wielokontenerowa (Docker Compose): stack **LEMP** (Linux, Nginx, MySQL, PHP) wraz
z **phpMyAdmin**. Dane wrażliwe dostarczane jako **Docker secrets** montowane pod `/run/secrets/`.

## Usługi

| Usługa | Kontener | Obraz | Sieci | Port |
|---|---|---|---|---|
| `nginx` | `lemp-nginx` | `nginx:1.27-alpine` | backend + frontend | 4001→80 |
| `php` | `lemp-php` | `jmalek623/lemp-php:8.3-fpm` (build) | backend | — |
| `mysql` | `lemp-mysql` | `mysql:8.4` | backend | — |
| `phpmyadmin` | `lemp-phpmyadmin` | `phpmyadmin:5.2` | backend | 6001→80 |

## Podział na sieci i uzasadnienie

PHP i MySQL są tylko w sieci `backend` (komunikują się wyłącznie wewnętrznie); Nginx jest
w `backend` (musi sięgnąć po PHP-FPM) i `frontend` (jest jedynym komponentem wystawionym na
świat); **phpMyAdmin dołączono tylko do `backend`** — potrzebuje jedynie dostępu do MySQL,
a do przeglądarki trafia przez opublikowany port `6001` (publikacja portu omija sieci Dockera),
więc zgodnie z zasadą najmniejszych uprawnień nie ma go w sieci publicznej `frontend`.

## Dane wrażliwe (secrets)

Jako secrets skonfigurowano poświadczenia: hasło roota MySQL oraz login i hasło użytkownika
aplikacji. Nazwa bazy nie jest poświadczeniem, więc pozostaje zwykłą zmienną w `.env`.
Sekret dostarczany jest dwuetapowo: top-level `secrets:` wiąże nazwę z plikiem `./secrets/*.txt`,
a atrybut `secrets:` przy usłudze montuje go w kontenerze pod `/run/secrets/<nazwa>`. MySQL czyta
wartości przez warianty `*_FILE`, a `index.php` przez `file_get_contents('/run/secrets/...')`.
Dzięki temu żadne hasło nie jest zapisane jawnym tekstem w `docker-compose.yml` ani w `environment`.

> Pliki `secrets/*.txt` to hasła demonstracyjne, celowo dołączone do repo, by umożliwić
> uruchomienie po sklonowaniu. W produkcji katalog `secrets/` wykluczamy z repozytorium.

## Uruchomienie

```powershell
docker compose build php
docker compose push php
docker compose up -d
```

## Weryfikacja

```powershell
docker compose ps
docker network inspect lemp_backend  --format "{{range .Containers}}{{.Name}} {{end}}"
docker network inspect lemp_frontend --format "{{range .Containers}}{{.Name}} {{end}}"
docker inspect lemp-mysql --format "{{json .Mounts}}" | ConvertFrom-Json | Format-Table Type, Source, Destination
```

- Strona startowa LEMP: <http://localhost:4001>
- phpMyAdmin (login `root`): <http://localhost:6001>

Zrzuty dowodowe znajdują się w folderze [`docs/`](docs/): działające kontenery, strona na
porcie 4001, założenie testowej bazy w phpMyAdmin, segmentacja sieci oraz sekrety jako bind mount.


