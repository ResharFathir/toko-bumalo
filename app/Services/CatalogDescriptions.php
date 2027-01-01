<?php

namespace App\Services;

final class CatalogDescriptions
{
    private const SIGNATURE = [
        'Nike Air Zoom Pegasus 40' => 'Pegasus 40 memberi respons yang terasa saat kaki beralih dari mendarat ke menolak. Pilihan untuk pelari yang ingin memakai satu pasang sepatu dari lari santai di awal pekan sampai latihan tempo.',
        'Adidas Ultraboost Light' => 'Ultraboost Light memadukan bantalan empuk dengan rasa ringan saat melangkah. Cocok untuk sesi lari jarak jauh atau jalan pagi ketika kamu ingin menambah beberapa putaran lagi.',
        'Puma Velocity Nitro 3' => 'Velocity Nitro 3 cocok untuk rutinitas lari yang melewati beberapa jenis permukaan. Daya cengkeramnya membantu menjaga pijakan saat rute berpindah dari aspal ke jalur taman.',
        'Mills Energetic Solar' => 'Mills Energetic Solar merupakan sepatu olahraga uniseks dari merek lokal. Padukan dengan celana jogger untuk jalan pagi atau celana panjang berpotongan lurus untuk kegiatan sehari-hari.',
        'Ortuseight Hyperblast' => 'Ortuseight Hyperblast menawarkan nuansa ringan untuk latihan di dalam ruangan. Pilihan untuk sesi gym yang dimulai dengan pemanasan dan berlanjut ke rangkaian latihan kebugaran.',
        'Nike Star Runner Kids' => 'Star Runner Kids hadir dengan bantalan empuk untuk menemani anak berlari dan bermain. Cocok dipadukan dengan seragam olahraga saat pelajaran di lapangan atau celana pendek saat akhir pekan.',
        'Asics Gel Contend 9' => 'GEL Contend 9 menggunakan bantalan gel untuk meredam benturan saat kaki mendarat. Pilihan bagi pelari yang menyukai langkah empuk saat berlatih rutin dengan tempo santai.',
        'Adidas Runfalcon 3.0' => 'Runfalcon 3.0 versi anak bisa dipakai untuk jalan pagi bersama keluarga, berlari di taman, dan kegiatan olahraga di sekolah. Padukan dengan kaus kaki setinggi mata kaki dan celana olahraga.',
        'Adidas Adizero Evo SL' => 'Adizero Evo SL cocok untuk pelari yang sering berganti tempo dalam satu sesi. Gunakan untuk lari jarak pendek di hari kerja atau latihan dengan beberapa putaran cepat di akhir pekan.',
    ];

    private const SERIES = [
        'Air Zoom Pulse' => 'Gaya atletis %s cocok untuk hari yang banyak dihabiskan dengan berjalan kaki.',
        'Street Runner' => '%s membawa gaya sepatu lari ke jalanan kota.',
        'Flex Motion' => '%s bisa dipakai untuk senam pagi atau jalan santai setelahnya.',
        'Trail Sprint' => 'Gaya luar ruang %s cocok untuk menyusuri jalur taman dan menikmati akhir pekan di alam terbuka.',
        'Court Pace' => '%s mengambil inspirasi dari tampilan klasik sepatu lapangan.',
        'Runflex Light' => '%s cocok untuk mengawali pagi dengan jalan cepat yang diselingi lari kecil.',
        'Cloud Runner' => 'Pilih %s untuk lari santai dengan kecepatan yang masih memungkinkanmu mengobrol.',
        'Speed Motion' => 'Nuansa sporty %s cocok untuk kegiatan yang berpindah dari ruang olahraga ke luar ruangan.',
        'Street Flex' => '%s mudah dipadukan dengan busana kasual untuk berkeliling kota.',
        'Pace Pro' => '%s cocok untuk latihan dengan irama teratur, seperti beberapa putaran di lintasan taman.',
        'Nitro Velocity' => 'Gaya lari %s pas untuk sesi olahraga pagi bersama teman.',
        'Urban Racer' => '%s memberi sentuhan gaya balap pada paduan kaus dan celana sehari-hari.',
        'Flex Drive' => 'Jadikan %s bagian dari rutinitas gerak ringan di rumah atau di taman.',
        'Rapid Pulse' => '%s cocok dipakai untuk kegiatan berirama cepat seperti senam mengikuti musik.',
        'Court Runner' => '%s memadukan gaya sepatu lapangan dengan tampilan khas sepatu lari.',
        'Gel Venture' => 'Tampilan luar ruang %s pas untuk perjalanan singkat ke tempat wisata alam.',
        'Road Sprint' => '%s cocok untuk mengisi pagi dengan lari jarak pendek di jalur beraspal.',
        'Dynamic Pace' => 'Pakai %s saat ingin bergantian antara berjalan dan berlari di rute yang sama.',
        'Trail Flex' => '%s memberi sentuhan gaya petualang pada pakaian akhir pekan.',
        'Swift Runner' => '%s cocok untuk menambah satu atau dua putaran lari setelah jalan pagi.',
        'Fresh Step' => 'Padukan %s dengan pakaian berwarna cerah untuk tampilan santai di siang hari.',
        'Balance Runner' => '%s bisa menemani latihan lari bertahap, mulai dari putaran pendek di sekitar rumah.',
        'Urban Pace' => '%s pas untuk menjelajahi kawasan kota dengan berjalan kaki.',
        'Flex Ride' => 'Pilih %s untuk perjalanan santai yang diselingi banyak kegiatan di luar ruangan.',
        'Motion Core' => 'Tampilan atletis %s mudah dipadukan dengan pakaian latihan sederhana.',
        'Energetic Move' => '%s cocok untuk mengawali hari dengan peregangan dan senam bersama.',
        'Neo Runner' => '%s bisa menemani lari pagi di sekitar rumah sebelum memulai kegiatan lain.',
        'Prime Flex' => 'Pilih %s untuk hari yang diisi dengan banyak gerak, dari jalan pagi sampai bermain di taman.',
        'Urban Sprint' => '%s memberi aksen sporty pada pakaian kasual untuk bepergian di tengah kota.',
        'Active Pace' => '%s cocok dipakai saat jalan cepat bersama keluarga atau mengikuti kegiatan olahraga bersama.',
        'Hyperdrive' => 'Gaya dinamis %s bisa menjadi fokus utama dalam paduan pakaian olahraga bernuansa netral.',
        'Aero Pace' => 'Kenakan %s untuk menikmati udara pagi sambil berjalan dengan langkah teratur.',
        'Catalyst Run' => '%s cocok untuk rutinitas lari yang diawali dengan jalan cepat dan ditutup dengan pendinginan.',
        'Hypersonic Flex' => 'Gaya sporty %s cocok untuk latihan gerak berirama atau aktivitas bersama teman.',
        'Solar Runner' => '%s bisa menemani lari santai menjelang sore di lintasan terbuka.',
    ];

    private const STYLING = [
        'Anak-anak' => [
            'Untuk hari olahraga di sekolah, padukan dengan kaus tim dan celana pendek.',
            'Saat anak bermain di luar, pilih kaus kaki yang menutupi bagian tumit.',
            'Celana jogger anak dan kaus bermotif memberi kesan ceria.',
            'Untuk acara keluarga, coba padukan dengan jaket tipis dan celana katun anak.',
            'Anak bisa memakainya dengan kaus favorit dan celana olahraga selutut.',
            'Untuk anak yang sedang tumbuh, sisakan sedikit ruang di depan jari kaki saat mencoba ukuran.',
        ],
        'Wanita' => [
            'Padukan dengan legging dan atasan longgar untuk gaya olahraga wanita yang santai.',
            'Coba kombinasi celana jogger wanita dan jaket pendek berwarna senada.',
            'Untuk gaya kasual wanita, pilih celana lurus yang jatuh tepat di atas mata kaki.',
            'Kenakan bersama rok olahraga dan kaus polos untuk tampilan yang lebih dinamis.',
            'Celana pendek wanita dan kaus kaki tinggi memberi sentuhan gaya retro.',
            'Lengkapi dengan atasan tanpa lengan dan celana olahraga berpinggang tinggi.',
        ],
        'Pria' => [
            'Padukan dengan celana pendek pria dan kaus berpotongan longgar.',
            'Coba kenakan dengan celana olahraga pria yang meruncing di pergelangan kaki.',
            'Untuk gaya pria yang simpel, pilih kaus polos dan celana pendek bernuansa gelap.',
            'Jaket olahraga pria dan celana jogger bisa melengkapi tampilan saat cuaca sejuk.',
            'Celana kargo pria berpotongan santai memberi kesan lebih kasual.',
            'Untuk gaya olahraga klasik, kenakan bersama kaus tim pria dan kaus kaki tinggi.',
        ],
        'Unisex' => [
            'Model uniseks ini serasi dengan celana jogger dan kaus polos.',
            'Untuk gaya uniseks yang santai, padukan dengan jaket tipis dan celana pendek.',
            'Padukan model uniseks ini dengan pakaian satu warna agar sepatu lebih menonjol.',
            'Coba kenakan sepatu uniseks ini bersama celana lurus dan kaus kaki kontras.',
            'Model uniseks ini cocok dipadukan dengan setelan olahraga bernuansa netral.',
            'Lengkapi gaya uniseks ini dengan kaus longgar dan celana di atas mata kaki.',
        ],
    ];

    public static function forProduct(string $name, string $brand, string $category, int $id): string
    {
        if (isset(self::SIGNATURE[$name])) {
            return self::SIGNATURE[$name];
        }

        $tips = self::STYLING[$category] ?? self::STYLING['Unisex'];
        $model = substr($name, strlen($brand) + 1);
        if (preg_match('/^(.+) (\\d{2})$/', $model, $matches) && isset(self::SERIES[$matches[1]])) {
            $variant = (int) $matches[2] - 1;
            $tip = $tips[($variant + array_search($matches[1], array_keys(self::SERIES))) % count($tips)];

            return sprintf(self::SERIES[$matches[1]], $name).' '.$tip;
        }

        // The original factory products have no reliable model names or technical specifications.
        $ideas = $category === 'Anak-anak' ? [
            'Sepatu %s untuk menemani anak bermain di halaman selepas sekolah.',
            'Pilih sepatu %s ini untuk jalan pagi bersama si kecil di akhir pekan.',
            'Sepatu anak dari %s ini pas untuk hari yang diisi permainan bersama teman.',
            'Gaya sporty sepatu %s ini cocok untuk kegiatan anak di luar kelas.',
            'Sepatu %s ini bisa dipakai anak untuk rekreasi atau jalan santai bersama keluarga.',
            'Untuk kegiatan olahraga bersama di sekolah, coba sepatu anak dari %s ini.',
        ] : [
            'Sepatu %s ini cocok untuk perjalanan harian yang banyak ditempuh dengan berjalan kaki.',
            'Gaya santai sepatu %s ini pas untuk menikmati akhir pekan di pusat kota.',
            'Sepatu dari %s ini bisa menemani jalan pagi dan sarapan bersama teman setelahnya.',
            'Pilih sepatu %s ini untuk bepergian dengan bawaan ringkas saat liburan singkat.',
            'Sepatu %s ini memberi sentuhan olahraga pada busana sehari-hari.',
            'Untuk jalan sore di taman, coba padukan sepatu %s ini dengan koleksi pakaian kasualmu.',
        ];

        $contexts = $category === 'Anak-anak' ? [
            'Jadikan sepatu %s ini pilihan untuk acara olahraga antarkelas.',
            'Sepatu anak dari %s ini cocok untuk bermain bersama teman di taman kota.',
            'Saat liburan sekolah tiba, sepatu %s ini bisa menemani anak menjelajahi tempat baru.',
            'Sepatu anak dari %s ini pas untuk kegiatan keluarga di hari bebas kendaraan.',
            'Ajak si kecil berkeliling kompleks dengan sepatu olahraga dari %s.',
            'Sepatu %s ini bisa menemani anak saat mengikuti kegiatan ekstrakurikuler.',
        ] : [
            'Kenakan sepatu %s ini saat menjelajahi kawasan baru dengan berjalan kaki.',
            'Gaya olahraga sepatu %s ini cocok untuk kegiatan santai di hari bebas kendaraan.',
            'Sepatu %s ini pas untuk menemani perjalanan dari rumah ke kampus.',
            'Saat agenda akhir pekan padat, sepatu %s ini mudah dipasangkan dengan berbagai gaya.',
            'Sepatu %s ini memberi aksen kasual untuk acara kumpul bersama teman.',
            'Untuk perjalanan dengan transportasi umum, coba sepatu bergaya sporty dari %s ini.',
        ];

        $cycle = count($ideas) * count($tips);
        $opening = $id >= 2 * $cycle ? $contexts : $ideas;
        $intro = sprintf($opening[$id % count($opening)], $brand);
        $tip = $tips[intdiv($id, count($ideas)) % count($tips)];

        return intdiv($id, $cycle) === 1 ? $tip.' '.$intro : $intro.' '.$tip;
    }
}
