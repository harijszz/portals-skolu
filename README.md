# Skolu Portāls

Latviešu skolēnu atzīmju uzskaites un mēneša stipendijas aprēķināšanas aplikācija, kas izveidota ar Laravel 13.

## Funkcijas

- Reģistrācija, login un lietotāju datu izolācija
- Priekšmetu un atzīmju izveidošana, rediģēšana un dzēšana
- Vidējo atzīmju aprēķinu un What-if kalkulators
- Atlasīta mēneša vidējais, kas aprēķināts no visām datētajām atzīmēm
- Lineāra stipendijas aprēķināšana un 12 mēnešu vēsture
- Faker demo dati: 10 skolēni, 12 mācību priekšmeti katram un atzīmes sešiem mēnešiem
- Kontroldarbu tēmas sagatavotas nākotnes AI konsultanta integrācijai

## Stipendijas diapazoni

| Mēneša vidējais | Stipendija |
| --- | ---: |
| zem 4,00 | 0 € |
| 4,00–4,99 | 16–30 € |
| 5,00–5,99 | 31–50 € |
| 6,00–7,99 | 51–80 € |
| 8,00–8,99 | 81–100 € |
| 9,00–10,00 | 101–120 € |

Summa tiek lineāri aprēķināta starp diapazona apakšējo un augšējo robežu. Vidējais vispirms tiek noapaļināts uz divām decimāldaļām.

## Demo piekļuve

Katram no 10 demo skolēniem ir savs e-pasts un parole. Pēc pierakstīšanās redzamas tikai viņa paša atzīmes un priekšmeti.

| Vārds | E-pasts | Parole |
| --- | --- | --- |
| Janis Berzins | `j.berzins@gmail.com` | `janis123` |
| Anna Ozolina | `anna.ozolina@gmail.com` | `anna1234` |
| Peteris Kalnins | `peteris.kalnins@gmail.com` | `peteris123` |
| Ilze Gaile | `ilze.gaile@gmail.com` | `ilze1234` |
| Maris Liepa | `maris.liepa@gmail.com` | `maris123` |
| Liga Dzintare | `liga.dzintare@gmail.com` | `liga1234` |
| Andris Vitols | `andris.vitols@gmail.com` | `andris123` |
| Santa Vitola | `santa.vitola@gmail.com` | `santa123` |
| Raimonds Lazda | `raimonds.lazda@gmail.com` | `raimonds123` |
| Kristine Silina | `kristine.silina@gmail.com` | `kristine123` |

## Lokālā palaišana

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm ci
npm run build
php artisan serve
```

Lai izveidotu vai atsvaidzinātu demo datus, izmanto:

```bash
php artisan migrate:fresh --seed
```

## Pārbaudes

```bash
composer test
./vendor/bin/pint --test
npm run build
```

## Tehnoloģijas

- Laravel 13
- PHP 8.3+
- SQLite
- FakerPHP
- Blade un Tailwind CSS
- PHPUnit un Vite
