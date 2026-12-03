<?php

use App\Models\User;
use App\Models\WriterPost;
use App\Models\WriterProfile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'member'");
        }

        if (!Schema::hasTable('writer_profiles')) {
            Schema::create('writer_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('tagline')->nullable();
                $table->string('quote')->nullable();
                $table->text('bio')->nullable();
                $table->string('email')->nullable();
                $table->string('location')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('writer_posts')) {
            Schema::create('writer_posts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('writer_profile_id')->constrained('writer_profiles')->cascadeOnDelete();
                $table->string('type')->default('poem'); // poem | book | story | article
                $table->string('title');
                $table->string('category')->nullable();
                $table->string('published_year')->nullable();
                $table->longText('content');
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        // Seed Asif Ahmed writer account & profile
        $user = User::firstOrCreate(
            ['email' => 'asif.ahmed.writer@gmail.com'],
            [
                'name' => 'Asif Ahmed',
                'password' => Hash::make('Asif@1234'),
                'role' => 'writer',
            ]
        );

        $profile = WriterProfile::firstOrCreate(
            ['slug' => 'asif-ahmed'],
            [
                'user_id' => $user->id,
                'name' => 'আসিফ আহমেদ',
                'tagline' => 'কবি, গল্পকার ও সাহিত্যানুরাগী — শব্দের মাধ্যমে মানুষের হৃদয় স্পর্শ করার সাধনায় নিবেদিত একটি সৃষ্টিশীল মন।',
                'quote' => 'শব্দই আমার অস্ত্র, কবিতাই আমার যুদ্ধ — মানবতার পক্ষে।',
                'bio' => "আমি আসিফ আহমেদ। ছেলেবেলা থেকেই শব্দের প্রতি আমার এক অদ্ভুত টান অনুভব করতাম। গ্রামের মাঠে বসে সন্ধ্যার আলো দেখতে দেখতে মনে হতো — এই সৌন্দর্যটুকু ধরে রাখতে হবে কোথাও।\n\nসেখান থেকেই শুরু কলমের সঙ্গে বন্ধুত্ব। আজ গল্প, কবিতা ও প্রবন্ধের মাধ্যমে আমি পাঠকের কাছে পৌঁছাতে চাই — সেই একই অনুভূতি নিয়ে, যেটা একসময় আমাকে লিখতে অনুপ্রাণিত করেছিল।",
                'email' => 'asif.ahmed.writer@gmail.com',
                'location' => 'বাংলাদেশ',
            ]
        );

        if (!$profile->posts()->exists()) {
            $profile->posts()->createMany([
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'পানি লাগবো পানি?',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৪',
                    'content' => 'এই বইয়ে জীবনের তৃষ্ণা, মানুষের প্রতি আকাঙ্ক্ষা এবং অস্তিত্বের প্রশ্নগুলো কবিতার ভাষায় উঠে এসেছে। এটি এখন পর্যন্ত সবচেয়ে বেশি বিক্রিত বই হিসেবে স্বীকৃতি পায়।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'পর জনম',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৩',
                    'content' => 'পরজন্মের স্বপ্ন, প্রেম ও বিচ্ছেদের ব্যথা নিয়ে রচিত এই কাব্যগ্রন্থ পাঠকের মনে গভীর ছাপ ফেলেছে।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_BOOK,
                    'title' => 'তোমার স্বপ্নে আমি',
                    'category' => 'কাব্যগ্রন্থ',
                    'published_year' => '২০২৩',
                    'content' => 'প্রিয়জনের স্বপ্নে বিচরণের অনুভূতি নিয়ে রচিত এই বইটি প্রেম, বিরহ ও আশার এক অপূর্ব সমন্বয়।',
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'নব উদ্যম',
                    'category' => 'বিশেষ কবিতা',
                    'published_year' => '২০২৬',
                    'content' => "এলো আজ নব উদ্যম\nহলো পঁচিশও অবসান\nঘুরেফিরে পৌষ-মাঘ\nনিয়ে শীতকাল ভিন্নতর।\nঅগ্রহায়ণে যাত্রা শীতের\nসকাল দিগন্ত পার\nবেয়ে গাছপালার উপর\nকুয়াশার চাদর গায়ে থান।\n\nক্রমে নব দিনের আগমন আসে\nপৌষ পেরিয়ে,\nমাঘে ঘোমটা খোলা শীতের\nসকাল ঘটায় পূর্ণরূপ—\nপ্রতাপশালী সূর্যটা ঢাকা\nপড়ে কুয়াশার ভারী আবরণে,\nলজ্জা রাঙা রূপ নিয়ে\nউঁকি দেয় পূর্ব দিগন্তে।\n\nসোনাঝরা এক চিলতে\nরোদ যেন শীতার্ত শরীরে দুর্লভ।\nখেজুর রসের কদর\nভাপা পিঠা আর ক্ষুধার্ত মন—\nকুয়াশারা বন্ধু হয়ে\nরাত জাগে সারাক্ষণ\nঅবহেলে করছে\nযারা রাত্রি নিরসন।",
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'তোমার কাছে ফেরা',
                    'category' => 'প্রেমের কবিতা',
                    'published_year' => '২০২৪',
                    'content' => "তোমার স্মৃতির পথে হেঁটে\nফিরে আসি বারবার,\nজানি তুমি নেই সেখানে\nতবু মন মানে না আর।\nশূন্য ঘরে তোমার গন্ধ\nআলো হয়ে ভাসে,\nপ্রতিটি সন্ধ্যা তোমাকে\nআরও কাছে টানে।",
                    'is_published' => true,
                ],
                [
                    'type' => WriterPost::TYPE_POEM,
                    'title' => 'বৃষ্টির গান',
                    'category' => 'প্রকৃতির কবিতা',
                    'published_year' => '২০২৩',
                    'content' => "বৃষ্টি পড়ে টাপুর টুপুর\nমাটির বুকে মিশে,\nমেঘের ভিড়ে রোদ লুকিয়ে\nহাসে আড়াল ঘেঁষে।\nপ্রতিটি ফোঁটায় জীবনের কথা\nমাটি শুনে মনে,\nবৃষ্টিতে ভেজা পৃথিবীটা\nজাগে নতুন আনে।",
                    'is_published' => true,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('writer_posts');
        Schema::dropIfExists('writer_profiles');
    }
};

