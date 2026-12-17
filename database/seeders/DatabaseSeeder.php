<?php

namespace Database\Seeders;

use App\Enums\RegistrationStatus;
use App\Enums\TrackColor;
use App\Enums\UserRole;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Talk;
use App\Models\Track;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Демо-данные, повторяющие контент макета Figma.
 *
 * Тестовые аккаунты (пароль у всех: password):
 *   admin@devmeetup.ru   — администратор
 *   anna@devmeetup.ru    — спикер (Анна Ковалёва), видит только свои доклады
 *   alexey@example.ru    — участник (Алексей Смирнов), зарегистрирован на #42
 */
class DatabaseSeeder extends Seeder
{
    /** Копирует картинку из макета (database/seeders/images) на диск public и возвращает путь */
    private function image(string $path): ?string
    {
        $source = __DIR__.'/images/'.$path;

        if (! is_file($source)) {
            return null;
        }

        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }

    public function run(): void
    {
        // ---- Пользователи -------------------------------------------------
        User::factory()->admin()->create([
            'name' => 'Администратор',
            'email' => 'admin@devmeetup.ru',
            'company' => null,
        ]);

        $annaUser = User::factory()->speaker()->create([
            'name' => 'Анна Ковалёва',
            'email' => 'anna@devmeetup.ru',
            'position' => 'Backend Lead',
            'company' => 'Nebula',
        ]);

        $alexey = User::factory()->create([
            'name' => 'Алексей Смирнов',
            'email' => 'alexey@example.ru',
            'position' => 'Frontend-разработчик',
            'company' => null,
            'avatar' => $this->image('avatars/alexey-smirnov.jpg'),
        ]);

        // ---- Треки ----------------------------------------------------------
        $tracks = collect([
            ['Backend', 'backend', TrackColor::Sky],
            ['Frontend', 'frontend', TrackColor::Amber],
            ['DevOps', 'devops', TrackColor::Emerald],
        ])->mapWithKeys(fn ($t, $i) => [$t[1] => Track::create([
            'name' => $t[0], 'slug' => $t[1], 'color' => $t[2], 'sort' => $i,
        ])]);

        // ---- Спикеры --------------------------------------------------------
        $speakerData = [
            'anna' => ['Анна Ковалёва', 'anna-kovaleva', 'Backend Lead', 'Nebula', 'backend', $annaUser->id],
            'ilya' => ['Илья Морозов', 'ilya-morozov', 'Design Systems Lead', 'Контур', 'frontend', null],
            'maria' => ['Мария Чен', 'maria-chen', 'SRE', 'Cloudline', 'devops', null],
            'pavel' => ['Павел Орлов', 'pavel-orlov', 'Staff Engineer', 'DataFlow', 'backend', null],
            'olga' => ['Ольга Лебедева', 'olga-lebedeva', 'Frontend Architect', 'Ясно', 'frontend', null],
            'denis' => ['Денис Соколов', 'denis-sokolov', 'Platform Engineer', 'Kite', 'devops', null],
            'alena' => ['Алёна Романова', 'alena-romanova', 'QA Engineer', 'Сфера', 'backend', null],
            'maxim' => ['Максим Волков', 'maxim-volkov', 'UI Engineer', 'Пульс', 'frontend', null],
        ];

        $speakers = collect($speakerData)->map(fn ($s, $key) => Speaker::create([
            'name' => $s[0],
            'slug' => $s[1],
            'position' => $s[2],
            'company' => $s[3],
            'track_id' => $tracks[$s[4]]->id,
            'user_id' => $s[5],
            'photo' => $this->image("speakers/{$s[1]}.jpg"),
            'bio' => "{$s[2]} в {$s[3]}. Рассказывает о практике, которую команда применяет в продакшене каждый день.",
            'sort' => array_search($key, array_keys($speakerData), true),
        ]));

        // ---- Ближайший митап #42 -------------------------------------------
        $date = Carbon::create(now()->year, 4, 18, 18, 0);
        if ($date->isPast()) {
            $date->addYear();
        }

        $event = Event::create([
            'number' => 42,
            'title' => 'ДевМитап #42',
            'subtitle' => 'Весна',
            'slug' => 'devmitap-42-vesna',
            'excerpt' => 'Четыре доклада от инженеров, живые вопросы и разговоры с коллегами после программы.',
            'description' => "Один вечер, четыре практических доклада и разработчики, которым есть чем поделиться.\n\nПосле программы — нетворкинг и ответы спикеров на вопросы.",
            'starts_at' => $date,
            'ends_at' => $date->copy()->addHours(4),
            'city' => 'Москва',
            'venue' => 'лофт «Код»',
            'address' => 'Москва, ул. Программистов, 42',
            'capacity' => 120,
            'poster' => $this->image('events/audience.jpg'),
            'registration_open' => true,
            'is_published' => true,
        ]);

        $program = [
            ['18:30', 'Очереди без боли', 'backend', 'anna'],
            ['19:20', 'Дизайн-системы в проде', 'frontend', 'ilya'],
            ['20:10', 'Наблюдаемость за вечер', 'devops', 'maria'],
            ['21:00', 'Postgres под нагрузкой', 'backend', 'pavel'],
        ];

        $talks = collect($program)->map(function ($row) use ($event, $date, $tracks, $speakers) {
            [$h, $m] = explode(':', $row[0]);
            $talk = Talk::create([
                'event_id' => $event->id,
                'track_id' => $tracks[$row[2]]->id,
                'title' => $row[1],
                'starts_at' => $date->copy()->setTime((int) $h, (int) $m),
                'duration_minutes' => 40,
                'description' => 'Практический доклад с примерами из продакшена.',
            ]);
            $talk->speakers()->attach($speakers[$row[3]]->id);

            return $talk;
        });

        // 103 занятых места из 120 → «Осталось 17 мест»
        $registration = Registration::create([
            'event_id' => $event->id,
            'user_id' => $alexey->id,
            'track_id' => $tracks['frontend']->id,
            'status' => RegistrationStatus::Registered,
            'ticket_code' => 'DM42-0184',
        ]);

        User::factory()->count(102)->create()->each(fn (User $u) => Registration::query()->forceCreate([
            'event_id' => $event->id,
            'user_id' => $u->id,
            'track_id' => $tracks->random()->id,
            'status' => RegistrationStatus::Registered,
            'created_at' => now()->subDays(random_int(0, 29)),
        ]));

        $alexey->favoriteTalks()->attach($talks[1]->id); // «Дизайн-системы в проде»

        // ---- Прошлые митапы и архив ----------------------------------------
        $past = [
            [41, 'Надёжные системы', 'Москва', [
                ['Kubernetes без магии', 'devops', 'maria', 2660],
                ['React Server Components', 'frontend', 'olga', 2354],
            ]],
            [40, 'Интерфейсы в масштабе', 'Санкт-Петербург', [
                ['Индексы: инструкция по выживанию', 'backend', 'pavel', 2883],
                ['Доступный интерфейс без боли', 'frontend', 'ilya', 2510],
            ]],
            [39, 'Платформа и данные', 'Москва', [
                ['Логи, метрики и здравый смысл', 'devops', 'denis', 2731],
                ['Go под высокой нагрузкой', 'backend', 'anna', 2465],
            ]],
            [38, 'Практика фронтенда', 'Казань', [
                ['Микрофронтенды без хаоса', 'frontend', 'olga', 2600],
            ]],
            [37, 'Облака без тумана', 'Москва', [
                ['Платформа для команд', 'devops', 'denis', 2400],
            ]],
            [36, 'Архитектура сегодня', 'Екатеринбург', [
                ['Профилактика багов на ревью', 'backend', 'alena', 2300],
            ]],
        ];

        // обложки видео — по порядку карточек архива в макете
        $thumbs = array_map(fn ($name) => $this->image("videos/{$name}.jpg"), ['server-room', 'design-desk', 'laptop-code']);
        $thumbOrder = [0, 1, 2, 1, 0, 2];
        $videoIndex = 0;

        foreach ($past as $i => [$number, $subtitle, $city, $pastTalks]) {
            $pastDate = now()->subMonths($i + 1)->startOfMonth()->addDays(7)->setTime(18, 0);

            $pastEvent = Event::create([
                'number' => $number,
                'title' => "ДевМитап #{$number}",
                'subtitle' => $subtitle,
                'slug' => "devmitap-{$number}",
                'excerpt' => "Записи и материалы митапа «{$subtitle}».",
                'starts_at' => $pastDate,
                'city' => $city,
                'venue' => 'лофт «Код»',
                'capacity' => 100,
                'registration_open' => false,
                'is_published' => true,
            ]);

            foreach ($pastTalks as $j => [$title, $track, $speaker, $duration]) {
                $talk = Talk::create([
                    'event_id' => $pastEvent->id,
                    'track_id' => $tracks[$track]->id,
                    'title' => $title,
                    'starts_at' => $pastDate->copy()->addMinutes(30 + $j * 50),
                ]);
                $talk->speakers()->attach($speakers[$speaker]->id);

                Video::create([
                    'talk_id' => $talk->id,
                    // ссылку на запись (YouTube / VK Видео / Rutube) добавьте в админке
                    'url' => null,
                    'thumbnail' => $thumbs[$thumbOrder[$videoIndex++ % count($thumbOrder)]],
                    'duration_seconds' => $duration,
                    'is_published' => true,
                    'published_at' => $pastDate->copy()->addWeek()->subMinutes($j),
                ]);
            }
        }

        // ---- FAQ --------------------------------------------------------------
        $faqs = [
            ['Участие бесплатное?', 'Да. Нужна только регистрация — количество мест ограничено.'],
            ['Можно прийти без регистрации?', 'Нет: вход по билету из личного кабинета. Если мест нет, встаньте в лист ожидания — при освобождении места регистрация пройдёт автоматически.'],
            ['Будет ли трансляция?', 'Прямой трансляции нет, но через неделю записи всех докладов появятся в архиве.'],
            ['Как попасть в лист ожидания?', 'Когда места заканчиваются, кнопка регистрации превращается в «Встать в лист ожидания». Первый в очереди получает освободившееся место автоматически и письмо на почту.'],
        ];

        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort' => $i]);
        }
    }
}
