@props([
    'type' => 'WebPage', // 'WebPage', 'Article', 'Organization'
    'post' => null,
])

@php
    $schoolName  = $settings['school_name']   ?? "Yanbu'ul Quran 1 Pati";
    $schoolDesc  = $settings['hero_subtitle'] ?? "Pondok Pesantren Tahfidzul Qur'an Yanbu'ul Quran 1 Pati Jawa Tengah";
    $schoolUrl   = url('/');
    $schoolLogo  = asset('images/og-default.jpg');
    $schoolAddr  = $settings['address']       ?? 'Pati, Jawa Tengah';
    $schoolPhone = '+' . ($settings['whatsapp_number'] ?? '6281234567890');
    $schoolEmail = $settings['email']         ?? 'info@yqbs.sch.id';

    $schema = match ($type) {
        'Organization' => [
            '@context'    => 'https://schema.org',
            '@type'       => 'EducationalOrganization',
            'name'        => $schoolName,
            'description' => $schoolDesc,
            'url'         => $schoolUrl,
            'logo'        => $schoolLogo,
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $schoolAddr,
                'addressLocality' => 'Pati',
                'addressRegion'   => 'Jawa Tengah',
                'addressCountry'  => 'ID',
            ],
            'telephone'   => $schoolPhone,
            'email'       => $schoolEmail,
            'sameAs'      => array_filter([
                $settings['instagram'] ?? null,
                $settings['youtube']   ?? null,
                $settings['facebook']  ?? null,
            ]),
        ],
        'Article' => $post ? [
            '@context'         => 'https://schema.org',
            '@type'            => 'NewsArticle',
            'headline'         => $post->title,
            'description'      => $post->excerpt ?? Str::limit(strip_tags($post->content ?? ''), 160),
            'image'            => $post->thumbnail_path
                                    ? (Str::startsWith($post->thumbnail_path, 'http')
                                        ? $post->thumbnail_path
                                        : asset('storage/' . $post->thumbnail_path))
                                    : $schoolLogo,
            'datePublished'    => $post->published_at?->toIso8601String(),
            'dateModified'     => $post->updated_at?->toIso8601String(),
            'author'           => ['@type' => 'Person', 'name' => $post->user?->name ?? 'Admin Pondok'],
            'publisher'        => [
                '@type' => 'Organization',
                'name'  => $schoolName,
                'logo'  => ['@type' => 'ImageObject', 'url' => $schoolLogo],
            ],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        ] : [],
        default => [
            '@context' => 'https://schema.org',
            '@type'    => 'WebPage',
            'name'     => $schoolName,
            'url'      => url()->current(),
            'isPartOf' => ['@type' => 'WebSite', 'url' => $schoolUrl, 'name' => $schoolName],
        ],
    };
@endphp

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
