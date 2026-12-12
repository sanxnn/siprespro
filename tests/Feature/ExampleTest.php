<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_introduces_siprespro(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Presensi kuliah,')
            ->assertSee('href="'.route('login', absolute: false).'"', false);
    }

    public function test_login_is_available_at_its_own_route(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSeeText('Selamat Datang')
            ->assertSee(route('authenticate'));

        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }
}
