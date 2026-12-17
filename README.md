# ДевМитап — портал IT-митапов

Laravel 12 · SQLite · Livewire 3 · Filament 3 · Tailwind CSS 4.
Публичная часть свёрстана по 6 макетам Figma: главная, митап, спикеры, архив, регистрация, личный кабинет.

## Запуск

Нужны PHP 8.2+ (расширения pdo_sqlite, mbstring, intl, fileinfo, gd или imagick), Composer и Node.js 20+.

```bash
composer install
composer run setup      # .env, ключ, база SQLite + демо-данные, storage:link, сборка фронта
php artisan serve       # или: composer run dev (сервер + vite + очередь + логи)
```

> **Windows:** путь к папке проекта не должен содержать кириллицу (например `C:\Users\Иван\...`) — PHP не сможет писать файлы. Положите проект, например, в `C:\projects\devmeetup`.
> В `php.ini` должны быть включены расширения `pdo_sqlite`, `sqlite3`, `mbstring`, `intl`, `fileinfo`, `gd`, `zip`, `openssl`, `curl`.

| Адрес | Что там |
|---|---|
| http://localhost:8000 | сайт |
| http://localhost:8000/admin | админка Filament |

Демо-аккаунты (пароль `password`):

* `admin@devmeetup.ru` — администратор;
* `anna@devmeetup.ru` — спикер, в админке видит только свои доклады;
* `alexey@example.ru` — участник с билетом DM42-0184.

**Регистрация.** Участники регистрируются на сайте (`/register`). Администраторы и спикеры регистрируются в админке (`/admin/register`) с инвайт-кодом из `.env`: `DEVMEETUP_ADMIN_INVITE_CODE` или `DEVMEETUP_SPEAKER_INVITE_CODE`. **Смените коды перед запуском в продакшене.**

Для автоматического перевода из листа ожидания нужен планировщик: `php artisan schedule:work` (или cron `* * * * * php artisan schedule:run`). Основной путь срабатывает сразу, через событие; планировщик раз в 5 минут подстраховывает.

## Структура

```
app/
  Enums/            UserRole, RegistrationStatus, WaitlistStatus, TrackColor, RegistrationOutcome
  Models/           User, Event, Talk, Speaker, Track, Registration, WaitlistEntry, Video, Faq, Setting
  Services/         RegistrationService, WaitlistService, FavoriteService
  Events/           SeatReleased
  Listeners/        PromoteFromWaitlist
  Observers/        RegistrationObserver, EventObserver
  Notifications/    WaitlistPromotedNotification
  Policies/         права доступа на каждую модель
  Http/Controllers  страницы, sitemap
  Http/Requests/    StoreRegistrationRequest, Auth/*
  Livewire/         ProgramSchedule, FavoriteButton, RegistrationForm, ArchiveBrowser,
                    Account/Dashboard, Auth/Login, Auth/Register
  Filament/         Resources (Events, Talks, Registrations, Waitlist, Speakers, Tracks,
                    Videos, Users, FAQ), Pages (ManageSettings, Auth/Register), Widgets
database/migrations все таблицы, индексы, мягкие удаления
resources/views/    Blade-страницы, компоненты, Livewire-шаблоны
```

## Лист ожидания: как это работает

1. `RegistrationService::register()` блокирует строку мероприятия (`lockForUpdate`). Если мест нет, участник попадает в `waitlist_entries`.
2. Освободилось место: регистрацию отменили, удалили, увеличили вместимость или снова открыли регистрацию. Тогда `RegistrationObserver` или `EventObserver` после коммита транзакции бросает событие `SeatReleased`.
3. `PromoteFromWaitlist` вызывает `WaitlistService::fillFreeSeats()`. Это делается в транзакции: берётся первый по `queued_at`, получает регистрацию и письмо. Повторяется, пока есть места.
4. Команда `waitlist:sync` по расписанию подстраховывает этот механизм. Есть и ручная кнопка в админке.

## Медиа

Фото спикеров, аватары, афиши и обложки видео загружаются в админке (диск `public`). Видео добавляется ссылкой (YouTube, VK Видео или Rutube, плеер встраивается автоматически) или файлом mp4/webm. Фото спикеров, афиша митапа и обложки видео взяты из макета Figma (`database/seeders/images`) и загружаются демо-данными автоматически. Если картинки у записи нет, показываются градиент и инициалы.

## Тесты

```bash
composer test
```

Есть сейчас:

* `tests/Feature/WaitlistPromotionTest` — лимит мест, перевод из очереди при отмене, удалении и увеличении вместимости, уведомление;
* `tests/Feature/LivewireComponentsTest` — фильтр программы по трекам, «В избранное», валидация формы регистрации;
* `tests/Feature/AccessControlTest` — публичные страницы, закрытые маршруты, доступ к админке, спикер видит только свои доклады, инвайт-коды.

Что стоит добавить:

* Unit: `Video::embed_url` для разных хостингов, генерация `ticket_code`, `Event::seatsLeft`;
* Feature/Filament: `Livewire::test(ListTalks::class)` под спикером видит только свои записи; действие «Отметить посещение»;
* Concurrency: две параллельные регистрации на последнее место (через `pcntl_fork` или отдельные процессы с файловой SQLite);
* Browser (Laravel Dusk или Playwright): сценарий «регистрация → билет в кабинете → отмена»; скриншот-тесты страниц против макета.

## SEO

Уже сделано:

* мета-теги title и description, Open Graph и Twitter, canonical на каждой странице;
* JSON-LD `Event` на странице митапа;
* `/sitemap.xml` (митапы, спикеры, архив);
* `robots.txt` закрывает `/admin` и `/account`, а приватные страницы помечены `noindex`;
* человекопонятные URL: `/events/devmitap-42-vesna`, `/speakers/anna-kovaleva`, `/archive?track=backend`.

Дальше: JSON-LD `VideoObject` и `Person` для архива и спикеров, генерация OG-картинок из афиши, `hreflang` при появлении англоязычной версии.

## Статистика

Уже есть в админке:

* виджет-сводка: заполненность ближайшего митапа, регистрации, очередь, доходимость, видео;
* график регистраций и записей в лист ожидания за 30 дней;
* таблица ближайших мероприятий;
* счётчик «в избранном» по докладам (у спикера на своём дашборде).

Что можно добавить:

1. Веб-аналитика: Яндекс Метрика или Plausible. Счётчик вставляется в `layouts/app` через `Setting` (поле в «Настройках сайта»), цели: «регистрация», «лист ожидания», «просмотр видео».
2. Собственные события: таблица `analytics_events` (тип, user_id, payload). Пишется Livewire-компонентами и плеером (`play-video`). Из неё строятся отчёты по воронке и популярности докладов.
3. Экспорт регистраций в CSV через Filament `ExportAction`, для бейджей и списков на входе.
