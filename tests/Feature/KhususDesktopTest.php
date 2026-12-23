<?php

namespace Tests\Feature;

use Tests\KantorTestCase;

class KhususDesktopTest extends KantorTestCase
{
    public function test_phone_notice_is_on_every_app_page_but_not_on_public_verification(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Buka SI-NADIN di komputer');
        $this->get(route('verifikasi'))->assertOk()->assertDontSee('Buka SI-NADIN di komputer');
        $this->actingAs($this->pegawai)->get(route('dashboard'))->assertOk()->assertSee('Buka SI-NADIN di komputer');
        $this->actingAs($this->admin)->get(route('arsip.index'))->assertOk()->assertSee('Buka SI-NADIN di komputer');
    }
}
