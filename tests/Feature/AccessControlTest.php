<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Event;
use App\Models\Speaker;
use App\Models\Talk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_available(): void
    {
        $event = Event::factory()->create(['slug' => 'devmitap-42-vesna']);

        $this->get('/')->assertOk();
        $this->get('/events/devmitap-42-vesna')->assertOk()->assertSee($event->title);
        $this->get('/speakers')->assertOk();
        $this->get('/archive')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_account_and_registration_require_login(): void
    {
        $event = Event::factory()->create();

        $this->get('/account')->assertRedirect('/login');
        $this->get(route('registration.create', $event))->assertRedirect('/login');
    }

    public function test_participant_cannot_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
    }

    public function test_speaker_can_edit_only_own_talks(): void
    {
        $speakerUser = User::factory()->speaker()->create();
        $speaker = Speaker::factory()->create(['user_id' => $speakerUser->id]);

        $own = Talk::factory()->create();
        $own->speakers()->attach($speaker);
        $foreign = Talk::factory()->create();

        $this->assertTrue($speakerUser->can('update', $own));
        $this->assertFalse($speakerUser->can('update', $foreign));
        $this->assertFalse($speakerUser->can('create', Talk::class));
        $this->assertFalse($speakerUser->can('viewAny', Event::class));
    }

    public function test_invite_code_determines_role(): void
    {
        $this->assertSame(UserRole::Admin, UserRole::fromInviteCode('test-admin-code'));
        $this->assertSame(UserRole::Speaker, UserRole::fromInviteCode('test-speaker-code'));
        $this->assertNull(UserRole::fromInviteCode('wrong'));
        $this->assertNull(UserRole::fromInviteCode(''));
    }
}
