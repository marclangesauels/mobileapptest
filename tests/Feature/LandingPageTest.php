<?php

use App\Livewire\LandingPage;
use App\Models\Workplace;
use Livewire\Livewire;

test('landing page renders successfully', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Sauels Mobile Platform');
});

test('landing page lists workplaces', function () {
    Workplace::create(['name' => 'Berlin Office', 'remote_id' => 'BER-001', 'settings' => []]);
    Workplace::create(['name' => 'Munich Factory', 'remote_id' => 'MUN-001', 'settings' => []]);

    Livewire::test(LandingPage::class)
        ->assertSee('Berlin Office')
        ->assertSee('Munich Factory')
        ->assertSee('BER-001');
});
