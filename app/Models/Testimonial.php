<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'period',
        'role',
        'role_ja',
        'quote',
        'quote_ja',
        'photo_path',
        'rating',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
    ];

    /**
     * Resolve URL foto alumni (mendukung aset bawaan di public/images/... maupun upload admin di storage/...).
     */
    public function getPhotoUrlAttribute(): string
    {
        if (!empty($this->photo_path)) {
            if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
                return $this->photo_path;
            }
            if (str_starts_with($this->photo_path, 'images/')) {
                return asset($this->photo_path);
            }
            return asset('storage/' . ltrim($this->photo_path, '/'));
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=2a3d3c&color=fff&size=200';
    }

    /**
     * Pastikan tabel testimonials ada di database dan isi 3 alumni awal secara otomatis jika tabel masih kosong.
     * Aman untuk shared hosting (cPanel/Dewaweb) walaupun migrasi belum sempat dijalankan manual.
     */
    public static function ensureTableAndSeed(): void
    {
        try {
            if (!Schema::hasTable('testimonials')) {
                Schema::create('testimonials', function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('period')->nullable();
                    $table->string('role');
                    $table->string('role_ja')->nullable();
                    $table->text('quote');
                    $table->text('quote_ja')->nullable();
                    $table->string('photo_path')->nullable();
                    $table->unsignedTinyInteger('rating')->default(5);
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();
                });
            }

            if (self::count() === 0) {
                $defaults = [
                    [
                        'name' => 'Fikri Padilah',
                        'period' => 'Maret 2023 - April 2024',
                        'role' => 'Siswa Nihongo Gakko "Kokusai Kotoba Gakuin" Shizuoka (Beasiswa Yomiuri Shinbun)',
                        'role_ja' => '静岡国際ことば学院 日本語学校生（読売新聞奨学生）',
                        'quote' => 'Belajar di LPK Kiseki Indonesia adalah salah satu pengalaman paling berharga buat aku. Awalnya bahasa Jepang terasa sulit, tapi berkat kesabaran dan bimbingan dari Sensei, saya bisa memahaminya sedikit demi sedikit langkah demi langkah. Suasana belajarnya hangat dan sangat kekeluargaan, membuat Fikri tidak hanya mendapatkan ilmu bahasa, tetapi juga belajar tentang kedisiplinan, etos kerja, dan budaya Jepang yang sesungguhnya.',
                        'quote_ja' => 'LPK Kiseki Indonesiaでの学びは、私にとって最も貴重な経験の一つです。最初は日本語が難しく感じられましたが、先生方の忍耐強いご指導のおかげで一歩ずつ理解できるようになりました。温かく家族のような雰囲気の中で、語学だけでなく、日本の規律や労働倫理、そして本物の日本文化まで学ぶことができました。',
                        'photo_path' => 'images/testimonials/fikri-padilah.jpg',
                        'rating' => 5,
                        'is_active' => true,
                    ],
                    [
                        'name' => 'Muhammad Rafiq M',
                        'period' => 'April 2023 - Oktober 2024',
                        'role' => 'Pekerja di Bidang Building Cleaning — Penempatan di Prefektur Nagano',
                        'role_ja' => 'ビルクリーニング分野 就労（長野県配属）',
                        'quote' => 'Saya memutuskan untuk bekerja ke Jepang karena budaya kerja orang Jepang yang rapi dan menghargai proses. Saya juga ingin membantu ekonomi keluarga dan menabung untuk masa depan. Saya belajar di LPK Kiseki Indonesia selama kurang lebih 1,5 tahun. Buat saya, LPK Kiseki bukan sekadar tempat kursus bahasa Jepang, tapi rumah kedua yang membentuk mental dan skill saya dari nol sampai bisa berangkat ke Jepang. Saya juga bersyukur bertemu Sensei-Sensei yang baik dan selalu sabar mengajarkan murid-muridnya. Tantangan terbesar selama belajar bahasa Jepang adalah berbicara. Karena kalau tidak digunakan setiap hari, mulut akan terasa kaku untuk berbicara bahasa Jepang. Saya juga pernah mengalami beberapa kegagalan selama proses pelatihan. Tapi ada Sensei di LPK Kiseki yang selalu menyemangati saya untuk tidak menyerah. Buat teman-teman yang punya cita-cita ke Jepang, niat harus kuat, percaya sama proses, dan nikmati saja setiap tahapnya di LPK.',
                        'quote_ja' => '日本の丁寧な労働文化とプロセスを大切にする姿勢に惹かれ、家族を支え将来に向けて貯金するために日本での就労を決意しました。LPK Kiseki Indonesiaで約1年半学びましたが、私にとってここは単なる日本語学校ではなく、ゼロから日本へ旅立つまで精神面とスキルを育ててくれた第二の故郷です。優しく忍耐強く教えてくださった先生方に感謝しています。学習中の最大の課題は会話でしたが、失敗を経験してもKisekiの先生方がいつも諦めないよう励ましてくれました。日本を目指す皆さん、強い意志を持ってプロセスを信じ、LPKでの一歩一歩を楽しんでください。',
                        'photo_path' => 'images/testimonials/muhammad-rafiq.jpg',
                        'rating' => 5,
                        'is_active' => true,
                    ],
                    [
                        'name' => 'Erlangga',
                        'period' => 'April 2024 - April 2025',
                        'role' => 'Pekerja di Bidang Kikaezeko (Alat Berat) — Penempatan di Nagoya, Prefektur Aichi',
                        'role_ja' => '機械施工（重機）分野 就労（愛知県名古屋市配属）',
                        'quote' => 'Saya bekerja ke Jepang karena ingin mencari pengalaman yang baru, sekaligus belajar budaya dan lingkungan yang disiplin. Saya belajar di LPK Kiseki Indonesia sekitar 1 tahun. Menurut saya, Kiseki bukan sekadar tempat belajar, tapi sudah seperti rumah dan keluarga kedua bagi saya. Selama belajar bahasa Jepang, tantangan terbesar yang saya rasakan adalah menghafal kotoba dan bunpō. Saya juga pernah mengalami kegagalan, yaitu saat mengikuti ujian JFT. Tapi itu menjadi pengalaman dan pelajaran untuk saya agar terus belajar dan tidak menyerah. Untuk teman-teman yang juga punya cita-cita ke Jepang, selalu berdoa dan berusaha, jangan menyerah. Semua pasti ada jalannya.',
                        'quote_ja' => '新しい経験を積みながら、規律ある文化や環境を学びたいと思い、日本で働くことを決めました。LPK Kiseki Indonesiaで約1年間学びましたが、私にとってKisekiは単なる学びの場ではなく、第二の家族・故郷のような存在です。語彙や文法の暗記は大変で、JFT試験に不合格になったこともありますが、それが諦めずに学び続ける大切な糧となりました。日本を目指す皆さん、常に祈り、努力し、決して諦めないでください。道は必ず開けます。',
                        'photo_path' => 'images/testimonials/erlangga.jpg',
                        'rating' => 5,
                        'is_active' => true,
                    ],
                ];

                foreach ($defaults as $item) {
                    self::create($item);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Testimonial ensureTableAndSeed notice: ' . $e->getMessage());
        }
    }
}
