<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_edit_and_delete_news(): void
    {
        Storage::fake('local');
        $this->actingAs($this->admin())->get('/admin/konten/berita/tambah')->assertOk();

        $data = [
            'title' => 'Berita kegiatan baru',
            'summary' => 'Ringkasan kegiatan',
            'body' => 'Rincian kegiatan <script>contoh</script>',
            'position' => 0,
            'status' => 'draft',
        ];
        $this->post('/admin/konten/berita', $data + [
            'attachment' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/konten/berita');

        $article = Content::where('title', $data['title'])->sole();
        $url = route('berita.show', $article->slug);
        $cover = route('berita.cover', $article->slug);
        $this->get($url)->assertNotFound();
        $this->get($cover)->assertNotFound();
        $this->get('/')->assertDontSee($article->title);
        $this->get("/admin/konten/faq/{$article->id}/edit")->assertNotFound();

        $data['status'] = 'published';
        $data['title'] = 'Berita hasil penyuntingan';
        $this->put("/admin/konten/berita/{$article->id}", $data)->assertSessionHasNoErrors();
        $this->get('/')->assertSee($data['title']);
        $this->get($url)->assertOk()->assertSee($data['body'])->assertDontSee('<script>contoh</script>', false);
        $this->get($cover)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->delete("/admin/konten/berita/{$article->id}")->assertRedirect('/admin/konten/berita');
        $this->get($url)->assertNotFound();
        Storage::disk('local')->assertMissing($article->file_path);
    }

    public function test_public_pdf_requires_publication_and_upload_must_be_pdf(): void
    {
        Storage::fake('local');
        $this->get('/publikasi/unduh/prosiding-layanan-dasar-2026')->assertOk()->assertDownload();
        $this->actingAs($this->admin());

        $data = ['title' => 'Policy Brief Uji', 'category' => 'policy-brief', 'position' => 0, 'status' => 'draft'];
        $invalidPdf = UploadedFile::fake()->createWithContent('palsu.pdf', '<html>contoh</html>');
        $this->post('/admin/konten/publikasi', $data + [
            'attachment' => new UploadedFile($invalidPdf->getPathname(), 'palsu.pdf', test: true),
        ])->assertSessionHasErrors('attachment');

        $this->post('/admin/konten/publikasi', $data + [
            'attachment' => UploadedFile::fake()->createWithContent('brief.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertSessionHasNoErrors();

        $publication = Content::where('title', $data['title'])->sole();
        $url = route('publikasi.unduh', $publication->slug);
        $this->get($url)->assertNotFound();
        $this->get("/admin/konten/publikasi/{$publication->id}/berkas")->assertDownload();

        $data['status'] = 'published';
        $this->put("/admin/konten/publikasi/{$publication->id}", $data)->assertSessionHasNoErrors();
        $this->get('/publikasi?category=policy-brief')->assertOk()->assertSee($publication->title);
        $this->get($url)->assertDownload($publication->slug.'.pdf');
        $this->get(route('publikasi.baca', $publication->slug))->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $data['status'] = 'draft';
        $this->put("/admin/konten/publikasi/{$publication->id}", $data)->assertSessionHasNoErrors();
        $this->get($url)->assertNotFound();
    }

    public function test_membership_content_is_public_only_once_published_and_admin_is_required(): void
    {
        $payload = ['title' => 'Bagaimana cara memperbarui data?', 'body' => 'Hubungi sekretariat.', 'position' => 0, 'status' => 'published'];

        $this->post('/admin/konten/faq', $payload)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->post('/admin/konten/faq', $payload)->assertRedirect('/admin/login');
        $this->actingAs($this->admin())->post('/admin/konten/faq', $payload)->assertSessionHasNoErrors();
        $this->get('/keanggotaan')->assertSee($payload['title']);
        $this->get('/')->assertSee($payload['title']);

        $payload['title'] = 'Informasi jadwal layanan';
        $this->post('/admin/konten/informasi', $payload)->assertSessionHasNoErrors();
        $this->get('/keanggotaan')->assertSee($payload['title']);
    }

    public function test_admin_seeder_provisions_one_account_without_resetting_its_password_on_rerun(): void
    {
        $password = 'contoh-password-aman-untuk-tes';
        config(['inaki.initial_admin_password' => $password]);

        $this->seed(AdminUserSeeder::class);
        config(['inaki.initial_admin_password' => 'password-kedua-yang-lebih-panjang']);
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin@inaki.or.id')->sole();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->post('/admin/login', ['email' => $admin->email, 'password' => $password])->assertRedirect('/admin/dashboard');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }
}
