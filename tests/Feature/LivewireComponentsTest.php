<?php

namespace Tests\Feature;

use App\Livewire\FavoriteButton;
use App\Livewire\ProgramSchedule;
use App\Livewire\RegistrationForm;
use App\Models\Event;
use App\Models\Talk;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireComponentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_filters_by_track(): void
    {
        $event = Event::factory()->create();
        $backend = Track::factory()->create(['name' => 'Backend', 'slug' => 'backend']);
        $frontend = Track::factory()->create(['name' => 'Frontend', 'slug' => 'frontend']);
        Talk::factory()->for($event)->create(['title' => 'Очереди без боли', 'track_id' => $backend->id]);
        Talk::factory()->for($event)->create(['title' => 'Дизайн-системы в проде', 'track_id' => $frontend->id]);

        Livewire::test(ProgramSchedule::class, ['event' => $event])
            ->assertSee('Очереди без боли')
            ->assertSee('Дизайн-системы в проде')
            ->call('setTrack', 'backend')
            ->assertSee('Очереди без боли')
            ->assertDontSee('Дизайн-системы в проде');
    }

    public function test_favorite_button_toggles_instantly(): void
    {
        $user = User::factory()->create();
        $talk = Talk::factory()->create();

        Livewire::actingAs($user)
            ->test(FavoriteButton::class, ['talk' => $talk])
            ->assertSet('favorited', false)
            ->call('toggle')
            ->assertSet('favorited', true)
            ->assertDispatched('favorites-updated')
            ->call('toggle')
            ->assertSet('favorited', false);
    }

    public function test_guest_favorite_redirects_to_login(): void
    {
        Livewire::test(FavoriteButton::class, ['talk' => Talk::factory()->create()])
            ->call('toggle')
            ->assertRedirect(route('login'));
    }

    public function test_registration_form_validates_and_registers(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();

        Livewire::actingAs($user)
            ->test(RegistrationForm::class, ['event' => $event])
            ->set('consent', false)
            ->call('submit')
            ->assertHasErrors(['consent' => 'accepted'])
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('flashType', 'success');

        $this->assertTrue($event->activeRegistrations()->where('user_id', $user->id)->exists());
    }
}
