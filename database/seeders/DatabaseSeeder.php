<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\GameRequirement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use LogicException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new LogicException('The demo seeder may only run in local or testing environments.');
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@seiunstore.test'],
            [
                'name' => 'Admin SeiunStore',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pengunjung@seiunstore.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'pengunjung',
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'Action', 'description' => 'Game penuh aksi cepat, pertarungan, dan refleks.'],
            ['name' => 'Adventure', 'description' => 'Eksplorasi dunia luas dengan cerita mendalam dan teka-teki perjalanan.'],
            ['name' => 'Puzzle', 'description' => 'Tantangan logika, pola, dan strategi berpikir kreatif.'],
            ['name' => 'Horror', 'description' => 'Atmosfer mencekam dengan misteri dan ketegangan psikologis.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        $gamesData = [
            [
                'title' => 'Lembah Awan',
                'description' => 'Jelajahi pulau melayang di atas lautan kabut dan kumpulkan fragmen cahaya kuno untuk membangkitkan mercusuar langit. Hadapi teka-teki angin, reruntuhan kuno, dan jalur rahasia di setiap pulau.',
                'game_url' => 'https://itch.io',
                'is_featured' => true,
                'categories' => ['Adventure', 'Puzzle'],
                'palette' => ['#263944', '#c58b57'],
                'requirements' => [
                    'os' => 'Windows 10 64-bit / Browser Modern',
                    'processor' => 'Intel Core i3 / AMD Ryzen 3',
                    'memory' => '4 GB RAM',
                    'storage' => '500 MB',
                ],
            ],
            [
                'title' => 'Simpul Waktu',
                'description' => 'Atur ulang aliran waktu selama 30 detik untuk memecahkan ruang teka-teki mekanik. Setiap langkahmu menciptakan bayangan masa lalu yang bisa bekerja sama dengan dirimu di masa kini.',
                'game_url' => 'https://itch.io',
                'is_featured' => true,
                'categories' => ['Puzzle'],
                'palette' => ['#2d4140', '#c58b57'],
                'requirements' => [
                    'os' => 'Windows 10 / macOS 12+',
                    'processor' => 'Dual Core 2.0 GHz',
                    'memory' => '2 GB RAM',
                    'storage' => '250 MB',
                ],
            ],
            [
                'title' => 'Lorong Senyap',
                'description' => 'Terjebak di gedung arsip tua tanpa listrik, andalkan suara langkah dan senter redup untuk menemukan kunci keluar sebelum bayangan penjaga mendekat.',
                'game_url' => 'https://itch.io',
                'is_featured' => true,
                'categories' => ['Horror', 'Adventure'],
                'palette' => ['#383845', '#e59585'],
                'requirements' => [
                    'os' => 'Windows 10 64-bit',
                    'processor' => 'Intel Core i5 / Ryzen 5',
                    'memory' => '8 GB RAM',
                    'storage' => '1.2 GB',
                ],
            ],
            [
                'title' => 'Bara Nusantara',
                'description' => 'Pertarungan arena cepat dengan senjata tradisional bergaya pixel-art. Kuasai kombo, tangkisan presisi, dan jurus elemen dalam turnamen pendek.',
                'game_url' => 'https://itch.io',
                'is_featured' => false,
                'categories' => ['Action'],
                'palette' => ['#4a6c7a', '#c58b57'],
                'requirements' => [
                    'os' => 'Windows 10 / Linux',
                    'processor' => 'Intel Core i3',
                    'memory' => '4 GB RAM',
                    'storage' => '400 MB',
                ],
            ],
            [
                'title' => 'Jejak Pelita',
                'description' => 'Petualangan naratif menyusuri desa pesisir saat festival lampion. Temui warga, selesaikan misi kecil, dan ungkap kisah di balik kapal tua.',
                'game_url' => 'https://itch.io',
                'is_featured' => false,
                'categories' => ['Adventure'],
                'palette' => ['#50704f', '#e9e5dc'],
                'requirements' => [
                    'os' => 'Windows 10 / Browser',
                    'processor' => 'Dual Core 1.8 GHz',
                    'memory' => '2 GB RAM',
                    'storage' => '300 MB',
                ],
            ],
            [
                'title' => 'Menara Aksara',
                'description' => 'Susun blok aksara kuno untuk membuka pintu ruang rahasia di menara batu. Setiap lantai menghadirkan aturan baru yang mengasah ketelitian.',
                'game_url' => 'https://itch.io',
                'is_featured' => false,
                'categories' => ['Puzzle', 'Action'],
                'palette' => ['#6b5a7e', '#c58b57'],
                'requirements' => [
                    'os' => 'Windows 10 / Browser',
                    'processor' => 'Dual Core 1.6 GHz',
                    'memory' => '2 GB RAM',
                    'storage' => '180 MB',
                ],
            ],
        ];

        foreach ($gamesData as $index => $item) {
            $slug = Str::slug($item['title']);
            $coverPath = "covers/{$slug}.svg";
            $this->ensureCoverSvg($coverPath, $item['title'], $item['categories'][0] ?? 'Game', $item['palette'][0], $item['palette'][1]);

            $game = Game::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'cover_image' => $coverPath,
                    'game_url' => $item['game_url'],
                    'is_featured' => $item['is_featured'],
                ]
            );

            $categoryIds = collect($item['categories'])
                ->map(fn (string $name) => $categories[$name]->id)
                ->all();
            $game->categories()->sync($categoryIds);

            GameRequirement::updateOrCreate(
                ['game_id' => $game->id],
                $item['requirements']
            );
        }
    }

    private function ensureCoverSvg(string $path, string $title, string $genre, string $bg, string $accent): void
    {
        if (Storage::disk('public')->exists($path)) {
            return;
        }

        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeGenre = htmlspecialchars(strtoupper($genre), ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500" fill="none">
  <rect width="800" height="500" fill="{$bg}"/>
  <circle cx="650" cy="110" r="140" fill="{$accent}" fill-opacity="0.14"/>
  <circle cx="140" cy="410" r="180" fill="#101820" fill-opacity="0.28"/>
  <path d="M0 390C160 330 280 430 460 370C610 320 710 360 800 330V500H0V390Z" fill="#101820" fill-opacity="0.45"/>
  <rect x="48" y="48" width="96" height="4" rx="2" fill="{$accent}"/>
  <text x="48" y="84" fill="{$accent}" font-family="Inter, Arial, sans-serif" font-size="16" font-weight="700" letter-spacing="2">{$safeGenre}</text>
  <text x="48" y="428" fill="#E9E5DC" font-family="Georgia, serif" font-size="42" font-weight="700">{$safeTitle}</text>
  <text x="48" y="460" fill="#A7B0B3" font-family="Inter, Arial, sans-serif" font-size="16">SeiunStore INDIE ARCHIVE</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);
    }
}
