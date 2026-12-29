<?php

// Nilai kontak dipakai di dua tempat (teks baru dan kunci lama), jadi didefinisikan sekali di sini.
$wa = env('CL_WHATSAPP', '6281234567890');
$email = env('CL_EMAIL', 'hello@customliving.id');
$alamat = "St. Ringroad Barat No. 25 RT 06 RW 25 Papringan, Bedog, Trihanggo Gamping,\n Sleman, DIY 55291 Indonesia";
$jam = 'Monday – Sunday, 08:30 – 17:00 WIB';

return [

    /*
    |----------------------------------------------------------------------
    | Teks bawaan website
    |----------------------------------------------------------------------
    | Sumber utama: tabel `pengaturan` (diedit lewat dashboard admin).
    | Nilai di bawah hanya cadangan bila database kosong. Ambil lewat pengaturan('key').
    | JANGAN menaruh rahasia di sini: repositori ini publik.
    */
    'teks' => [
        // Umum
        'logo' => null,
        'meta_title' => 'Custom Living — Handcrafted Solid Teak Furniture from Jepara',
        'meta_description' => 'Handcrafted solid teak furniture and bespoke interior pieces from Jepara for residential and hospitality spaces.',
        'announcement' => 'Handcrafted in Jepara • 5-Year Solid Wood Warranty • Nationwide & Bali Delivery',

        // Kontak
        'whatsapp' => $wa,
        'whatsapp_tampil' => '+62 812-3456-7890',
        'email' => $email,
        'alamat' => $alamat,
        'jam' => $jam,
        'instagram' => 'customlivingindonesia',
        'tiktok' => 'customliving.id',

        // About
        'about_eyebrow' => 'About Us',
        'about_judul' => "Crafted in Jepara\nfor Modern Living",
        'about_paragraf' => 'Custom Living pairs three generations of Javanese joinery with clean, contemporary proportions. Every piece is made to order from sustainably sourced Perhutani teak for homes, villas, and hospitality spaces.',
        'about_stats' => [
            ['angka' => '3 Gen', 'label' => 'Jepara Atelier'],
            ['angka' => '100%', 'label' => 'Perhutani Teak'],
            ['angka' => '5 Years', 'label' => 'Wood Warranty'],
        ],
        'about_cards' => [
            [
                'title' => 'Furniture',
                'description' => 'Tables, seating, cabinetry, and architectural joinery tailored to proportion.',
                'image' => null,
            ],
            [
                'title' => 'Lighting',
                'description' => 'Floor, table, and pendant luminaires in patinated brass, stone, and glass.',
                'image' => null,
            ],
            [
                'title' => 'Artwork',
                'description' => 'Sculptures and tactile wall reliefs created for gallery-grade interiors.',
                'image' => null,
            ],
            [
                'title' => 'Decoration',
                'description' => 'Decorative vessels, objects, and architectural signage with quiet character.',
                'image' => null,
            ],
        ],

        // Katalog dan News
        'catalog_eyebrow' => 'Live Inventory Catalog',
        'catalog_judul' => 'Explore Our Teak Collection',
        'catalog_deskripsi' => 'Filter by category to check Ready Stock availability or Pre-Order workshop production schedules directly from our catalog.',
        'news_eyebrow' => 'Journal & Projects',
        'news_judul' => 'Latest News',
        'news_subjudul' => 'Custom Living Always Update',

        // CTA WhatsApp
        'cta_eyebrow' => 'Direct Consultation',
        'cta_judul' => "Let Us Craft a Warm,\nEnduring Space Together.",
        'cta_deskripsi' => 'Share your room dimensions or inspiration photos. Our design specialists reply within the same business day.',
        'cta_tombol' => 'Chat on WhatsApp Now',
        'cta_pesan_wa' => 'Halo Custom Living, saya ingin berkonsultasi.',
        'wa_pesan_produk' => 'Halo Custom Living, saya tertarik dengan {nama} (ID #{id}).',

        // Footer
        'footer_deskripsi' => 'Handcrafted solid teak furniture and bespoke interior pieces from Jepara for residential and hospitality spaces.',
        'footer_tagline' => 'Jepara Craftsmanship • Yogyakarta Showroom',
    ],

    'whatsapp' => $wa,
    'email' => $email,
    'alamat' => $alamat,
    'jam' => $jam,
    'instagram' => 'customliving.id',
    'tiktok' => 'customliving.id',
];
