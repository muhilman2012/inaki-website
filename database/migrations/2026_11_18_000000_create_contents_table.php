<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('title', 200);
            $table->string('slug', 180)->unique();
            $table->string('summary', 500)->nullable();
            $table->text('body')->nullable();
            $table->string('category', 30)->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['type', 'published_at']);
        });

        $initialContent = [
            [
                'type' => 'berita',
                'slug' => 'sejarah-pendirian',
                'title' => 'Momen Bersejarah Pendirian Ikatan Nasional Analis Kebijakan',
                'summary' => 'INAKI resmi disahkan sebagai wadah tunggal organisasi profesi bagi Jabatan Fungsional Analis Kebijakan (JFAK). Pengukuhan ini disahkan langsung oleh Kepala Lembaga Administrasi Negara (LAN) pada 3 Juli 2025, dengan acara puncak peringatan pada 4 Juli 2025 yang kemudian ditetapkan sebagai hari lahir resmi perkumpulan INAKI di Indonesia.',
                'body' => 'INAKI resmi disahkan sebagai wadah tunggal organisasi profesi bagi Jabatan Fungsional Analis Kebijakan (JFAK). Pengukuhan ini disahkan langsung oleh Kepala Lembaga Administrasi Negara (LAN) pada 3 Juli 2025, dengan acara puncak peringatan pada 4 Juli 2025 yang kemudian ditetapkan sebagai hari lahir resmi perkumpulan INAKI di Indonesia.',
                'file_path' => 'images/hero-deklarasi.jpg',
                'position' => 0,
                'published_at' => '2025-07-04 00:00:00',
            ],
            [
                'type' => 'publikasi',
                'slug' => 'prosiding-layanan-dasar-2026',
                'title' => 'Buku Prosiding: Layanan Dasar Inklusif Berkelanjutan',
                'body' => 'Buku Prosiding Resmi INAKI 2026. Menghimpun pemikiran strategis, rekomendasi berbasis bukti (evidence-based policy), serta dokumentasi ilmiah hasil kolaborasi resmi antara INAKI, Program SKALA (Kemitraan Australia-Indonesia), Badan Strategi Kebijakan Dalam Negeri (BSKDN) Kemendagri, dan Lembaga Administrasi Negara (LAN RI) dalam rangkaian momentum penyambutan lebih dari 1.000 anggota aktif INAKI di seluruh Indonesia.',
                'category' => 'prosiding',
                'file_path' => 'files/buku-prosiding-layanan-dasar-inaki-2026.pdf',
                'position' => 0,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'publikasi',
                'slug' => 'pedoman-darurat-bencana-2026',
                'title' => 'Buku Pedoman Teknis Kesiapsiagaan Darurat Bencana',
                'body' => 'Panduan Operasional Cepat INAKI. Menghadapi situasi krisis pasca bencana, Pemerintah Daerah membutuhkan instrumen manajerial dan kebijakan yang ringkas, terarah, dan dapat segera dieksekusi di lapangan. Pedoman ini dirumuskan khusus oleh Ikatan Nasional Analis Kebijakan (INAKI) guna memandu pemangku kepentingan daerah, BPBD, dinas teknis, serta Analis Kebijakan (JFAK) dalam menyelenggarakan respon tanggap darurat yang cepat, terkoordinasi, adaptif, dan akuntabel.',
                'category' => 'pedoman',
                'file_path' => 'files/buku-pedoman-darurat-bencana-inaki-2026.pdf',
                'position' => 1,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'publikasi',
                'slug' => 'anggaran-dasar-inaki',
                'title' => 'Anggaran Dasar (AD) INAKI',
                'body' => null,
                'category' => 'regulasi',
                'file_path' => 'files/anggaran-dasar-inaki.pdf',
                'position' => 2,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'publikasi',
                'slug' => 'anggaran-rumah-tangga-inaki',
                'title' => 'Anggaran Rumah Tangga (ART) INAKI',
                'body' => null,
                'category' => 'regulasi',
                'file_path' => 'files/anggaran-rumah-tangga-inaki.pdf',
                'position' => 3,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-1',
                'title' => 'Apakah keanggotaan INAKI hanya untuk Jabatan Fungsional Analis Kebijakan?',
                'body' => 'INAKI terbuka bagi seluruh pemangku kepentingan kebijakan publik! Meskipun dibentuk sebagai wadah organisasi profesi utama bagi pejabat fungsional Analis Kebijakan (JFAK) berdasarkan mandat PermenPAN-RB No. 1/2023 dan Peraturan LAN No. 14/2020, keanggotaan INAKI juga terbuka untuk ASN non-JFAK, akademisi kampus, peneliti lembaga riset, serta praktisi independen di bidang formulasi dan evaluasi kebijakan.',
                'position' => 0,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-2',
                'title' => 'Apa persyaratan untuk menjadi Anggota INAKI?',
                'body' => 'Mengisi formulir online, mengunggah bukti SK Jabatan Fungsional (bagi JFAK) atau surat tugas/identitas profesi (bagi Non-JFAK), pas foto resmi, serta menyetujui Kode Etik dan Kode Perilaku Analis Kebijakan Indonesia.',
                'position' => 1,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-3',
                'title' => 'Iuran keanggotaan digunakan untuk apa?',
                'body' => 'Iuran anggota dialokasikan secara transparan untuk penyelenggaraan pelatihan dan peningkatan kompetensi berkelanjutan, penerbitan Policy Brief dan jurnal ilmiah, penyediaan advokasi hukum dan etika profesi, serta operasional kesekretariatan dan pemeliharaan portal digital.',
                'position' => 2,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-4',
                'title' => 'Apakah benefit bergabung menjadi anggota INAKI?',
                'body' => 'Akses penuh ke repositori artikel dan jurnal, kesempatan mengikuti bimtek/diklat bersertifikat resmi LAN RI, jejaring komunitas ribuan analis kebijakan se-Indonesia, hak suara dalam musyawarah organisasi, serta Kartu Tanda Anggota (KTA) digital resmi dengan QR verifikasi.',
                'position' => 3,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-5',
                'title' => 'Apa kegunaan dari nomor anggota INAKI?',
                'body' => 'Nomor Registrasi Anggota (NRA/KTA) berfungsi sebagai bukti identitas profesi resmi, verifikasi kepesertaan pada forum ilmiah dan pelatihan nasional, validasi angka kredit pengembangan profesi, dan otentikasi dalam portal layanan terpadu.',
                'position' => 4,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-6',
                'title' => 'Apa yang dimaksud dengan Komisariat dan Cabang INAKI?',
                'body' => 'Komisariat merupakan perwakilan organisasi tingkat Kementerian/Lembaga (seperti Komite LAN RI dan Komite BPOM), sedangkan Pengurus Cabang mengoordinasikan anggota di tingkat provinsi, kabupaten, dan kota di seluruh Indonesia.',
                'position' => 5,
                'published_at' => '2026-01-01 00:00:00',
            ],
            [
                'type' => 'faq',
                'slug' => 'faq-keanggotaan-7',
                'title' => 'Bagaimana cara membentuk Komisariat dan Cabang INAKI?',
                'body' => 'Sekurang-kurangnya 10 orang anggota aktif di suatu instansi atau daerah dapat mengajukan usulan mandat inisiator kepada Pengurus Pusat INAKI melalui info@inaki.or.id untuk kemudian diterbitkan Surat Keputusan Mandat Pembentukan Resmi.',
                'position' => 6,
                'published_at' => '2026-01-01 00:00:00',
            ],
        ];

        foreach ($initialContent as $item) {
            DB::table('contents')->insert($item + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
