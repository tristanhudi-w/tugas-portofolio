<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_seeded_portfolio_data(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('home'));

        $response->assertSuccessful();
        $response->assertSee('Tristan Hudi Wibisono');
        $response->assertSee('Project Control &amp; Material Planning', false);
        $response->assertSee('Infrastruktur Jaringan MikroTik &amp; WinBox', false);
        $response->assertSee('Penyiaran Radio &amp; Manajemen Event', false);
    }

    public function test_about_page_displays_bio_and_skills_from_database(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('about.index'));

        $response->assertSuccessful();
        $response->assertSee('Tristan Hudi Wibisono');
        $response->assertSee('MikroTik RouterOS &amp; WinBox', false);
        $response->assertSee('Universitas Paramadina');
        $response->assertSee('SMK Budhi Warman 1');
    }

    public function test_projects_page_displays_all_projects_and_resume_table(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('projects.index'));

        $response->assertSuccessful();
        $response->assertSee('Tabel Rekapitulasi Riwayat Hidup');
        $response->assertSee('5 Langkah Metodologi Kerja Berorientasi Hasil');
        $response->assertSee('PT. Bintang Komunikasi Utama');
    }

    public function test_contact_page_renders_and_stores_message(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->get(route('contact.create'))
            ->assertSuccessful()
            ->assertSee('tristan.wibi@gmail.com');

        $response = $this->post(route('contact.store'), [
            'nama' => 'Pengunjung Test',
            'email' => 'visitor@example.com',
            'telepon' => '08123456789',
            'kategori' => 'magang',
            'subjek' => 'Tawaran Magang IT',
            'pesan' => 'Halo Tristan, salam kenal!',
            'source' => 'contact',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('tbl_kontak', [
            'nama' => 'Pengunjung Test',
            'email' => 'visitor@example.com',
            'subjek' => 'Tawaran Magang IT',
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from(route('contact.create'))->post(route('contact.store'), [
            'nama' => '',
            'email' => 'invalid-email',
            'pesan' => '',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['nama', 'email', 'pesan']);
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_legacy_html_and_php_routes_redirect_to_laravel_routes(): void
    {
        $this->get('/index.html')->assertRedirect('/');
        $this->get('/index.php')->assertRedirect('/');
        $this->get('/portofolio.html')->assertRedirect('/proyek');
        $this->get('/kontak.html')->assertRedirect('/kontak');
        $this->get('/contact.php')->assertRedirect('/kontak');
    }

    public function test_portfolio_models_support_factories_and_scopes(): void
    {
        Project::factory()->create(['is_featured' => true, 'urutan' => 2]);
        Project::factory()->create(['is_featured' => false, 'urutan' => 1]);
        Education::factory()->create(['urutan' => 1]);
        Experience::factory()->create(['urutan' => 1]);
        Skill::factory()->create(['kategori' => 'spesialisasi', 'urutan' => 1]);
        Skill::factory()->create(['kategori' => 'metodologi', 'urutan' => 1]);
        Profile::factory()->create();

        $this->assertCount(1, Project::query()->featured()->get());
        $this->assertCount(1, Skill::query()->category('spesialisasi')->get());
        $this->assertCount(1, Skill::query()->category('metodologi')->get());
    }
}
