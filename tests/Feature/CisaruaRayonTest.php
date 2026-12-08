<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\PiketLog;
use App\Models\PulangBareng;
use App\Models\PulangComment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CisaruaRayonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_timezone_is_asia_jakarta_and_live_wib_clock_exists(): void
    {
        $this->assertEquals('Asia/Jakarta', config('app.timezone'));

        $dashboard = $this->get('/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('wib-live-clock');

        $pulang = $this->get('/pulang');
        $pulang->assertStatus(200);
        $pulang->assertSee('wib-live-clock');
    }

    public function test_seeder_creates_44_members_and_auto_student_user_accounts(): void
    {
        $this->assertDatabaseCount('members', 44);

        $this->assertDatabaseHas('users', [
            'email' => 'carvidyanerlita@smkwikrama.sch.id',
            'name' => 'Carvidya Nerlita',
            'role' => 'siswa',
        ]);

        $carvidya = User::where('email', 'carvidyanerlita@smkwikrama.sch.id')->firstOrFail();
        $this->assertTrue(Hash::check('12510887', $carvidya->password));
    }

    public function test_admin_adding_member_automatically_creates_student_user_account(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('members.store'), [
            'nis' => '12699999',
            'name' => 'Ahmad Zaky Pratama',
            'piket_day' => 'Senin',
            'is_pkl' => '0',
        ]);

        $response->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'nis' => '12699999',
            'name' => 'Ahmad Zaky Pratama',
        ]);

        $user = User::where('email', 'ahmadzakypratama@smkwikrama.sch.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals('siswa', $user->role);
        $this->assertTrue(Hash::check('12699999', $user->password));
    }

    public function test_daily_wib_reset_filters_yesterday_pulang_and_comments(): void
    {
        $yesterday = Carbon::now('Asia/Jakarta')->subDay()->toDateString();

        PulangBareng::create([
            'student_name' => 'Siswa Kemarin',
            'date' => $yesterday,
            'jam_pulang' => '16:00',
            'titik_kumpul' => 'Gerbang',
            'tujuan' => 'Cisarua',
        ]);

        PulangComment::create([
            'author_name' => 'Pelapor Kemarin',
            'traffic_status' => 'Macet',
            'date' => $yesterday,
            'comment' => 'Macet kemarin',
        ]);

        $response = $this->get('/pulang');
        $response->assertStatus(200);
        $response->assertDontSee('Siswa Kemarin');
        $response->assertDontSee('Macet kemarin');
    }

    public function test_pulang_cancel_route_and_method_work(): void
    {
        $siswa = User::where('email', 'carvidyanerlita@smkwikrama.sch.id')->firstOrFail();
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $entry = PulangBareng::create([
            'user_id' => $siswa->id,
            'student_name' => $siswa->name,
            'date' => $today,
            'jam_pulang' => '16:00',
            'titik_kumpul' => 'Gerbang Wikrama',
            'tujuan' => 'Cisarua',
        ]);

        $response = $this->actingAs($siswa)->post(route('pulang.cancel', $entry->id));
        $response->assertRedirect(route('pulang.index'));
        $this->assertDatabaseMissing('pulang_barengs', ['id' => $entry->id]);
    }

    public function test_piket_statistics_sync_with_piket_logs_and_alpa_triggers_sanction(): void
    {
        $member = Member::firstOrFail();
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $response = $this->post(route('piket.update-status'), [
            'member_id' => $member->id,
            'status' => 'Alpa',
            'date' => $today,
            'notes' => 'Tidak hadir',
        ]);

        $response->assertRedirect();
        $member->refresh();
        $this->assertTrue($member->sanction_active);

        $piketPage = $this->get('/piket');
        $piketPage->assertStatus(200);
        $piketPage->assertSee('1 Alpa (Sanksi)');
    }

    public function test_profile_page_and_password_change_work(): void
    {
        $carvidya = User::where('email', 'carvidyanerlita@smkwikrama.sch.id')->firstOrFail();

        // Guest redirected to login
        $this->get('/profile')->assertRedirect('/login');

        // Authenticated sees profile with initials and default password warning
        $page = $this->actingAs($carvidya)->get('/profile');
        $page->assertStatus(200);
        $page->assertSee('CN');
        $page->assertSee('12510887');
        $page->assertSee('carvidyanerlita@smkwikrama.sch.id');
        $page->assertSee('Masih Menggunakan NIS Bawaan');

        // Wrong current password fails
        $fail = $this->actingAs($carvidya)->post(route('profile.password'), [
            'current_password' => 'salah123',
            'password' => 'baru1234',
            'password_confirmation' => 'baru1234',
        ]);
        $fail->assertSessionHasErrors('current_password');

        // Valid change succeeds
        $ok = $this->actingAs($carvidya)->post(route('profile.password'), [
            'current_password' => '12510887',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);
        $ok->assertRedirect(route('profile.index'));

        $carvidya->refresh();
        $this->assertTrue(Hash::check('rahasia123', $carvidya->password));
    }

    public function test_all_primary_pages_and_pdf_exports_return_success(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        foreach (['/dashboard', '/piket', '/pulang', '/kas', '/inventaris', '/prestasi', '/photocopy', '/bk', '/login'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->actingAs($admin)->get('/members')->assertStatus(200);

        $piketPdf = $this->get(route('piket.export-pdf'));
        $piketPdf->assertStatus(200);
        $piketPdf->assertHeader('content-type', 'application/pdf');

        $kasPdf = $this->get(route('kas.export-pdf'));
        $kasPdf->assertStatus(200);
        $kasPdf->assertHeader('content-type', 'application/pdf');

        $invPdf = $this->get(route('inventaris.export-pdf'));
        $invPdf->assertStatus(200);
        $invPdf->assertHeader('content-type', 'application/pdf');
    }
}
