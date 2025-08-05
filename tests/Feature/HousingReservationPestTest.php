<?php

use App\Models\Perum;
use App\Models\UnitPerum;
use App\Models\Agen;
use App\Models\Klien;
use App\Models\BlokPerum;
use App\Models\Reservasi;
use Carbon\Carbon;

beforeEach(function () {
    // Create test data
    $this->block = BlokPerum::create(['nama_blok' => 'Block A']);

    $this->perum = Perum::create([
        'nama_perum' => 'Test Residence',
        'legalitas' => 'SHM & IMB Ready',
        'alamat' => 'Test Address',
        'selling_point' => 'Modern living',
        'pembayaran' => 'Cash, KPR',
    ]);

    $this->unit = UnitPerum::create([
        'id_perum' => $this->perum->id_perum,
        'id_blok' => $this->block->id_blok,
        'nomor' => '001',
        'type' => 'Type 45',
        'luas_bangun' => 45,
        'luas_tanah' => 84,
        'kamar_tidur' => 2,
        'kamar_mandi' => 2,
        'harga' => 500000000,
        'status_unit' => 'tersedia',
        'deskripsi' => 'Beautiful unit',
    ]);

    $this->agent = Agen::create([
        'nama_agen' => 'Test Agent',
        'username' => 'testagent',
        'password' => bcrypt('password'),
        'no_hp' => '081234567890',
        'email' => 'agent@test.com',
        'alamat' => 'Agent Address',
    ]);

    $this->client = Klien::create([
        'nama_klien' => 'Test Client',
        'username' => 'testclient',
        'password' => bcrypt('password'),
        'no_hp' => '081234567891',
        'email' => 'client@test.com',
        'alamat' => 'Client Address',
    ]);
});

test('it displays the main housing page', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) =>
        $page->component('welcome')
            ->has('perums')
            ->has('agents')
            ->has('stats')
    );
});

test('it displays housing complex details', function () {
    $response = $this->get("/housing/{$this->perum->id_perum}");

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) =>
        $page->component('housing/show')
            ->has('perum')
            ->has('agents')
            ->where('perum.nama_perum', $this->perum->nama_perum)
    );
});

test('it can get available time slots', function () {
    $tomorrow = Carbon::tomorrow();
    
    $response = $this->post('/api/available-time-slots', [
        'date' => $tomorrow->format('Y-m-d'),
        'unit_id' => $this->unit->id_unit,
        'agent_id' => $this->agent->id_agen,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['slots']);
    
    $slots = $response->json('slots');
    expect($slots)->toBeArray();
    expect($slots)->not->toBeEmpty();
    
    // Check that slots are within business hours (09:00 - 17:00)
    foreach ($slots as $slot) {
        $time = Carbon::parse($slot);
        expect($time->hour)->toBeGreaterThanOrEqual(9);
        expect($time->hour)->toBeLessThanOrEqual(17);
    }
});

test('it returns empty slots for past dates', function () {
    $yesterday = Carbon::yesterday();
    
    $response = $this->post('/api/available-time-slots', [
        'date' => $yesterday->format('Y-m-d'),
        'unit_id' => $this->unit->id_unit,
        'agent_id' => $this->agent->id_agen,
    ]);

    $response->assertStatus(200);
    $response->assertJson(['slots' => []]);
});

test('it can create a reservation', function () {
    $tomorrow = Carbon::tomorrow();
    
    $response = $this->post('/housing/reserve', [
        'unit_id' => $this->unit->id_unit,
        'agent_id' => $this->agent->id_agen,
        'client_name' => 'New Client',
        'client_email' => 'newclient@test.com',
        'client_phone' => '081234567892',
        'reservation_date' => $tomorrow->format('Y-m-d'),
        'reservation_time' => '10:00',
    ]);

    $response->assertRedirect();
    
    // Check that reservation was created
    expect(Reservasi::where('id_unit', $this->unit->id_unit)
        ->where('id_agen', $this->agent->id_agen)
        ->where('jam_reservasi', '10:00')
        ->where('status_reservasi', 'pending')
        ->whereDate('tgl_reservasi', $tomorrow->format('Y-m-d'))
        ->exists())->toBeTrue();

    // Check that client was created or found
    $this->assertDatabaseHas('kliens', [
        'email' => 'newclient@test.com',
        'nama_klien' => 'New Client',
    ]);
});

test('it validates reservation data', function () {
    $response = $this->post('/housing/reserve', [
        // Missing required fields
    ]);

    $response->assertSessionHasErrors([
        'unit_id',
        'agent_id',
        'client_name',
        'client_email',
        'client_phone',
        'reservation_date',
        'reservation_time',
    ]);
});

test('it shows correct statistics on homepage', function () {
    $response = $this->get('/');

    $response->assertInertia(fn ($page) =>
        $page->has('stats')
            ->where('stats.total_complexes', 1)
            ->where('stats.available_units', 1)
            ->where('stats.total_agents', 1)
            ->where('stats.active_reservations', 0)
    );
});

test('it filters units by availability', function () {
    // Create another unit that's not available
    UnitPerum::create([
        'id_perum' => $this->perum->id_perum,
        'id_blok' => $this->block->id_blok,
        'nomor' => '002',
        'type' => 'Type 54',
        'luas_bangun' => 54,
        'luas_tanah' => 90,
        'kamar_tidur' => 3,
        'kamar_mandi' => 2,
        'harga' => 650000000,
        'status_unit' => 'terjual', // Not available
        'deskripsi' => 'Sold unit',
    ]);

    $response = $this->get("/housing/{$this->perum->id_perum}");

    $response->assertInertia(fn ($page) =>
        $page->has('perum.units', 1) // Should only show available units
    );
});