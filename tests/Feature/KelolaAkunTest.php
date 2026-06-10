<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Menguji aturan role pada modul "Kelola Akun":
 * - Hanya Admin (pemilik klinik) yang boleh membuat, mereset sandi, dan
 *   menghapus akun dokter/staf, serta mengganti kata sandinya sendiri.
 * - Dokter & Staf tidak boleh mengakses pengelolaan akun maupun ganti sandi.
 */
class KelolaAkunTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function dokter(): User
    {
        return User::factory()->create(['role' => 'dokter']);
    }

    private function staf(): User
    {
        return User::factory()->create(['role' => 'staf_administrasi']);
    }

    public function test_admin_dapat_membuka_halaman_kelola_akun(): void
    {
        $this->actingAs($this->admin())
            ->get(route('akun.index'))
            ->assertOk();
    }

    public function test_admin_dapat_membuat_akun_dokter(): void
    {
        $this->actingAs($this->admin())
            ->post(route('akun.store'), [
                'name' => 'dr. Budi',
                'username' => 'budi',
                'role' => 'dokter',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('akun.index'));

        $akun = User::where('username', 'budi')->first();
        $this->assertNotNull($akun);
        $this->assertSame('dokter', $akun->role);
        $this->assertTrue(Hash::check('rahasia123', $akun->password));
    }

    public function test_admin_dapat_membuat_akun_staf(): void
    {
        $this->actingAs($this->admin())
            ->post(route('akun.store'), [
                'name' => 'Siti Staf',
                'username' => 'siti',
                'role' => 'staf_administrasi',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('akun.index'));

        $this->assertSame('staf_administrasi', User::where('username', 'siti')->first()->role);
    }

    public function test_admin_tidak_dapat_membuat_akun_admin(): void
    {
        $this->actingAs($this->admin())
            ->post(route('akun.store'), [
                'name' => 'Admin Palsu',
                'username' => 'palsu',
                'role' => 'admin',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['username' => 'palsu']);
    }

    public function test_admin_dapat_mereset_sandi_akun_dokter(): void
    {
        $dokter = $this->dokter();

        $this->actingAs($this->admin())
            ->put(route('akun.reset.update', $dokter), [
                'password' => 'sandibaru99',
                'password_confirmation' => 'sandibaru99',
            ])
            ->assertRedirect(route('akun.index'));

        $this->assertTrue(Hash::check('sandibaru99', $dokter->fresh()->password));
    }

    public function test_admin_dapat_menghapus_akun_staf(): void
    {
        $staf = $this->staf();

        $this->actingAs($this->admin())
            ->delete(route('akun.destroy', $staf))
            ->assertRedirect(route('akun.index'));

        $this->assertDatabaseMissing('users', ['id' => $staf->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_admin_lain(): void
    {
        $lain = $this->admin();

        $this->actingAs($this->admin())
            ->delete(route('akun.destroy', $lain))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $lain->id]);
    }

    public function test_dokter_tidak_dapat_mengakses_kelola_akun(): void
    {
        $this->actingAs($this->dokter())
            ->get(route('akun.index'))
            ->assertForbidden();
    }

    public function test_staf_tidak_dapat_mengakses_kelola_akun(): void
    {
        $this->actingAs($this->staf())
            ->get(route('akun.index'))
            ->assertForbidden();
    }

    public function test_hanya_admin_yang_dapat_mengakses_ganti_sandi(): void
    {
        $this->actingAs($this->dokter())->get(route('password.edit'))->assertForbidden();
        $this->actingAs($this->staf())->get(route('password.edit'))->assertForbidden();
        $this->actingAs($this->admin())->get(route('password.edit'))->assertOk();
    }

    public function test_admin_memiliki_akses_penuh_ke_modul_dokter_dan_staf(): void
    {
        $admin = $this->admin();

        // Modul Staf (antrian) & Dokter (rekam medis) dapat diakses admin.
        // Catatan: laporan.index memakai fungsi SQL MONTH() khusus MySQL sehingga
        // tidak diuji di sini (DB pengujian memakai SQLite).
        $this->actingAs($admin)->get(route('antrian.index'))->assertOk();
        $this->actingAs($admin)->get(route('riwayat.pasien'))->assertOk();
    }
}
