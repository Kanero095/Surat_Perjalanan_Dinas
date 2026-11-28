<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('access control', function () {
    it('redirects guests to login for all user management endpoints', function (string $method, string $uri) {
        $target = User::factory()->user()->create();
        $resolvedUri = str_replace('{user}', (string) $target->id, $uri);

        $response = $this->call($method, $resolvedUri);

        $response->assertRedirect(route('login'));
    })->with([
        'index' => ['GET', '/users'],
        'create' => ['GET', '/users/create'],
        'store' => ['POST', '/users'],
        'edit' => ['GET', '/users/{user}/edit'],
        'update' => ['PUT', '/users/{user}'],
        'destroy' => ['DELETE', '/users/{user}'],
    ]);

    it('forbids standard users from accessing user management endpoints', function (string $method, string $uri) {
        $staff = User::factory()->user()->create();
        $target = User::factory()->user()->create();
        $resolvedUri = str_replace('{user}', (string) $target->id, $uri);

        $response = $this->actingAs($staff)->call($method, $resolvedUri);

        $response->assertForbidden();
    })->with([
        'index' => ['GET', '/users'],
        'create' => ['GET', '/users/create'],
        'store' => ['POST', '/users'],
        'edit' => ['GET', '/users/{user}/edit'],
        'update' => ['PUT', '/users/{user}'],
        'destroy' => ['DELETE', '/users/{user}'],
    ]);

    it('hides the user management menu link from standard users', function () {
        $staff = User::factory()->user()->create();

        $response = $this->actingAs($staff)->get(route('dashboard'));

        $response->assertOk()
            ->assertDontSee('Manajemen User')
            ->assertDontSee(route('users.index'));
    });

    it('shows the user management menu link to administrators', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Manajemen User')
            ->assertSee(route('users.index'));
    });
});

describe('listing and searching users', function () {
    it('allows admins to view and search users case-insensitively', function () {
        $admin = User::factory()->admin()->create(['name' => 'Kepala Keuangan']);
        $matchingUser = User::factory()->user()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@spm.local',
        ]);
        $otherUser = User::factory()->user()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@spm.local',
        ]);

        $response = $this->actingAs($admin)->get(route('users.index', ['search' => 'BUDI']));

        $response->assertOk()
            ->assertSee($matchingUser->name)
            ->assertSee($matchingUser->email)
            ->assertDontSee($otherUser->name);
    });

    it('escapes html in user names on the listing page', function () {
        $admin = User::factory()->admin()->create();
        User::factory()->user()->create([
            'name' => '<script>alert("xss")</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    });
});

describe('creating users', function () {
    it('allows admins to create a new user with role and hashed password', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Bendahara Baru',
            'email' => 'bendahara@spm.local',
            'role' => 'user',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'bendahara@spm.local')->first();

        expect($created)->not->toBeNull()
            ->and($created->name)->toBe('Bendahara Baru')
            ->and($created->role)->toBe('user')
            ->and($created->email_verified_at)->not->toBeNull()
            ->and(Hash::check('rahasia123', $created->password))->toBeTrue();
    });

    it('rejects invalid user creation input', function () {
        $admin = User::factory()->admin()->create(['email' => 'admin@spm.local']);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => '',
            'email' => 'admin@spm.local',
            'role' => 'superadmin',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
        expect(User::count())->toBe(1);
    });
});

describe('updating users', function () {
    it('updates name, email, and role without overwriting password when password is empty', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->user()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@spm.local',
            'password' => Hash::make('passwordLama'),
        ]);

        $response = $this->actingAs($admin)->put(route('users.update', $staff), [
            'name' => 'Nama Baru',
            'email' => 'baru@spm.local',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $staff->refresh();

        expect($staff->name)->toBe('Nama Baru')
            ->and($staff->email)->toBe('baru@spm.local')
            ->and($staff->role)->toBe('admin')
            ->and(Hash::check('passwordLama', $staff->password))->toBeTrue();
    });

    it('resets a user password when a new password is provided during edit', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->user()->create([
            'password' => Hash::make('passwordLama'),
        ]);

        $response = $this->actingAs($admin)->put(route('users.update', $staff), [
            'name' => $staff->name,
            'email' => $staff->email,
            'role' => 'user',
            'password' => 'passwordBaru99',
            'password_confirmation' => 'passwordBaru99',
        ]);

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $staff->refresh();

        expect(Hash::check('passwordBaru99', $staff->password))->toBeTrue()
            ->and(Hash::check('passwordLama', $staff->password))->toBeFalse();
    });

    it('rejects duplicate email belonging to another user during update', function () {
        $admin = User::factory()->admin()->create(['email' => 'admin@spm.local']);
        $staff = User::factory()->user()->create(['email' => 'staff@spm.local']);

        $response = $this->actingAs($admin)->put(route('users.update', $staff), [
            'name' => 'Staff Updated',
            'email' => 'admin@spm.local',
            'role' => 'user',
        ]);

        $response->assertSessionHasErrors(['email']);
        expect($staff->fresh()->email)->toBe('staff@spm.local');
    });
});

describe('deleting users', function () {
    it('allows admins to delete another user', function () {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->user()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $staff));

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($staff);
    });

    it('prevents an admin from deleting their own currently logged-in account', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $admin));

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($admin);
    });
});
