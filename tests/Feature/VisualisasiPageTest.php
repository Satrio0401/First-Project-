<?php

use App\Filament\Pages\Visualisasi;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;

it('renders the visualisasi page with tabs and filters', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Filament::setCurrentPanel(Filament::getPanel('admin'));

    Livewire::test(Visualisasi::class)
        ->assertSuccessful()
        ->assertSee('Tampilkan Komisariat')
        ->assertSee('Tampilkan Anggota')
        ->assertSee('Filter Komisariat')
        ->assertSee('Filter Jurusan')
        ->assertSee('Filter Tahun Masuk HMI')
        ->assertSee('Filter Jenis Kelamin')
        ->assertSee('Cari Nama Anggota')
        ->assertSee('Reset Filter')
        ->assertDontSee('Lihat Semua Anggota')
        ->assertDontSee('Kembali ke Peta Komisariat');
});
