<?php

use App\Mail\ContactReply;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function newContact(array $overrides = []): Contact
{
    return Contact::create(array_merge([
        'name' => 'Abebe Kebede',
        'email' => 'abebe@example.com',
        'organization' => 'Ministry of Health',
        'message' => 'We would like a management system for our regional offices.',
    ], $overrides));
}

test('the public navbar has no login link', function () {
    $this->get('/')->assertOk()->assertDontSee('/login');
});

test('the login page opens when /login is typed', function () {
    $this->get('/login')->assertOk()->assertSee('Sign in');
});

test('guests are sent to the login page from the dashboard', function () {
    $this->get('/dashboard')->assertRedirect('/login');
    $this->get('/dashboard/messages/1')->assertRedirect('/login');
});

test('an admin can sign in and sees the sidebar with messages', function () {
    $user = User::factory()->create(['password' => 'secret-pass-1']);
    newContact();

    $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-1'])
        ->assertRedirect('/dashboard');

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Messages')
        ->assertSee('Sign out')
        ->assertSee('Abebe Kebede');
});

test('wrong credentials are rejected', function () {
    $user = User::factory()->create(['password' => 'secret-pass-1']);

    $this->post('/login', ['email' => $user->email, 'password' => 'nope'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a signed in admin is sent from /login to the dashboard', function () {
    $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/dashboard');
});

test('signing out returns to the website', function () {
    $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

test('opening a message marks it as read', function () {
    $contact = newContact();

    $this->actingAs(User::factory()->create())
        ->get("/dashboard/messages/{$contact->id}")
        ->assertOk()
        ->assertSee('We would like a management system');

    expect($contact->fresh()->read_at)->not->toBeNull();
});

test('an admin can reply by email and the reply is saved', function () {
    Mail::fake();
    $admin = User::factory()->create();
    $contact = newContact();

    $this->actingAs($admin)
        ->post("/dashboard/messages/{$contact->id}/reply", [
            'subject' => 'Re: Your message',
            'body' => 'Thank you, we will call you tomorrow.',
        ])
        ->assertRedirect("/dashboard/messages/{$contact->id}");

    Mail::assertSent(ContactReply::class, fn ($mail) => $mail->hasTo('abebe@example.com'));

    $this->assertDatabaseHas('contact_replies', [
        'contact_id' => $contact->id,
        'user_id' => $admin->id,
        'subject' => 'Re: Your message',
    ]);
});

test('the reply email renders the reply and the original message', function () {
    $contact = newContact();
    $mail = new ContactReply($contact, 'Re: Your message', "Line one\nLine two");

    $mail->assertSeeInHtml('Hello Abebe Kebede');
    $mail->assertSeeInHtml('Line one');
    $mail->assertSeeInHtml('We would like a management system');
});

test('a reply needs a subject and a body', function () {
    Mail::fake();
    $contact = newContact();

    $this->actingAs(User::factory()->create())
        ->post("/dashboard/messages/{$contact->id}/reply", ['subject' => '', 'body' => ''])
        ->assertSessionHasErrors(['subject', 'body']);

    Mail::assertNothingSent();
});

test('replied messages can be filtered', function () {
    $admin = User::factory()->create();
    $answered = newContact(['name' => 'Answered Person']);
    newContact(['name' => 'Waiting Person']);
    $answered->replies()->create(['user_id' => $admin->id, 'subject' => 'Hi', 'body' => 'Hello there']);

    $this->actingAs($admin)->get('/dashboard?filter=replied')
        ->assertSee('Answered Person')
        ->assertDontSee('Waiting Person');
});

test('an admin can delete a message', function () {
    $contact = newContact();

    $this->actingAs(User::factory()->create())
        ->delete("/dashboard/messages/{$contact->id}")
        ->assertRedirect('/dashboard');

    $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
});

test('the admin:create command makes a user who can sign in', function () {
    $this->artisan('admin:create', ['email' => 'boss@zeylatech.com', '--name' => 'Boss', '--password' => 'long-password-1'])
        ->assertSuccessful();

    $this->post('/login', ['email' => 'boss@zeylatech.com', 'password' => 'long-password-1'])
        ->assertRedirect('/dashboard');
});

test('a message sent from the website contact form shows up in the dashboard', function () {
    $this->post('/contact', [
        'name' => 'Selam Tesfaye',
        'email' => 'selam@example.com',
        'organization' => 'Green NGO',
        'message' => 'Please contact us about a new website for our NGO.',
    ])->assertRedirect('/#contact');

    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertSee('Selam Tesfaye')
        ->assertSee('New');
});

test('guests cannot open or use the admin registration', function () {
    $this->get('/dashboard/admins')->assertRedirect('/login');
    $this->post('/dashboard/admins', [
        'name' => 'Intruder', 'email' => 'x@example.com',
        'password' => 'password123', 'password_confirmation' => 'password123',
    ])->assertRedirect('/login');

    $this->assertDatabaseMissing('users', ['email' => 'x@example.com']);
});

test('an admin can register another admin who can then sign in', function () {
    $this->actingAs(User::factory()->create())
        ->post('/dashboard/admins', [
            'name' => 'New Admin', 'email' => 'new@zeylatech.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])
        ->assertRedirect('/dashboard/admins');

    auth()->logout();

    $this->post('/login', ['email' => 'new@zeylatech.com', 'password' => 'password123'])
        ->assertRedirect('/dashboard');
});

test('admin registration validates the form', function () {
    $existing = User::factory()->create();

    $this->actingAs($existing)
        ->post('/dashboard/admins', [
            'name' => '', 'email' => $existing->email,
            'password' => 'short', 'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors(['name', 'email', 'password']);
});

test('an admin can remove another admin but not themselves', function () {
    $me = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($me)->delete("/dashboard/admins/{$other->id}")->assertRedirect('/dashboard/admins');
    $this->assertDatabaseMissing('users', ['id' => $other->id]);

    $this->actingAs($me)->delete("/dashboard/admins/{$me->id}")->assertSessionHas('error');
    $this->assertDatabaseHas('users', ['id' => $me->id]);
});

test('the sidebar links to the admins page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertSee('Admins')
        ->assertSee('/dashboard/admins');
});

test('messages are paginated 10 per page', function () {
    foreach (range(1, 12) as $i) {
        newContact(['name' => "Person {$i}", 'email' => "p{$i}@example.com"]);
    }
    $admin = User::factory()->create();

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('Showing')
        ->assertSee('of')
        ->assertSee('page=2', false)
        ->assertSee('Person 12')   // newest first
        ->assertDontSee('Person 1<', false);

    $this->actingAs($admin)->get('/dashboard?page=2')
        ->assertOk()
        ->assertSee('Person 2')
        ->assertDontSee('Person 12');
});

test('messages can be searched by name, email, organization and text', function () {
    newContact(['name' => 'Almaz Tadesse', 'email' => 'almaz@example.com', 'organization' => 'Blue Nile Bank', 'message' => 'We need a mobile banking app.']);
    newContact(['name' => 'Dawit Haile', 'email' => 'dawit@example.com', 'organization' => 'Sunrise School', 'message' => 'Looking for a school portal.']);
    $admin = User::factory()->create();

    $this->actingAs($admin)->get('/dashboard?q=almaz')->assertSee('Almaz Tadesse')->assertDontSee('Dawit Haile');
    $this->actingAs($admin)->get('/dashboard?q=dawit@example')->assertSee('Dawit Haile')->assertDontSee('Almaz Tadesse');
    $this->actingAs($admin)->get('/dashboard?q=Sunrise')->assertSee('Dawit Haile')->assertDontSee('Almaz Tadesse');
    $this->actingAs($admin)->get('/dashboard?q=banking')->assertSee('Almaz Tadesse')->assertDontSee('Dawit Haile');
});

test('a search with no matches says so', function () {
    newContact();

    $this->actingAs(User::factory()->create())->get('/dashboard?q=zzzzqqq')
        ->assertOk()
        ->assertSee('No messages match')
        ->assertSee('0 results');
});

test('search works together with the filters and is kept across pages', function () {
    $admin = User::factory()->create();
    $answered = newContact(['name' => 'Answered Selam', 'message' => 'Need a website please.']);
    newContact(['name' => 'Waiting Selam', 'message' => 'Need a website too.']);
    $answered->replies()->create(['user_id' => $admin->id, 'subject' => 'Hi', 'body' => 'Hello there']);

    $this->actingAs($admin)->get('/dashboard?filter=replied&q=selam')
        ->assertSee('Answered Selam')
        ->assertDontSee('Waiting Selam');

    foreach (range(1, 12) as $i) {
        newContact(['name' => "Bekele {$i}", 'email' => "b{$i}@example.com"]);
    }

    $this->actingAs($admin)->get('/dashboard?q=bekele')
        ->assertSee('q=bekele', false)
        ->assertSee('page=2', false);
});

test('the top navbar shows the greeting, unread bell and account menu', function () {
    newContact();

    $this->actingAs(User::factory()->create(['name' => 'Hanna Bekele']))->get('/dashboard')
        ->assertOk()
        ->assertSee('Hanna')
        ->assertSee('1 unread message')
        ->assertSee('Sign out');
});
