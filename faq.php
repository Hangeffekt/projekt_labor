<?php
$faqSections = [
    'rolunk' => [
        'title' => 'Rólunk',
        'intro' => 'Ismerd meg a webshopot és azt, hogyan dolgozunk.',
        'questions' => [
            ['question' => 'Kik vagyunk?', 'answer' => 'Egy online áruház vagyunk, ahol a kínálatunkban szereplő termékeket egyszerűen böngészheted és rendelheted meg.'],
            ['question' => 'Hogyan vehetitek fel velünk a kapcsolatot?', 'answer' => 'Kapcsolatfelvételhez használd a webshopban megadott elérhetőségeket.'],
        ],
    ],
    'vasarlas' => [
        'title' => 'Vásárlásról',
        'intro' => 'A rendelés és a fizetés legfontosabb tudnivalói.',
        'questions' => [
            ['question' => 'Hogyan tudok rendelni?', 'answer' => 'Válaszd ki a terméket, tedd a kosárba, majd a kosárból lépj tovább a szállítási adatok megadásához.'],
            ['question' => 'Hol látom a kosaram tartalmát?', 'answer' => 'A fejlécben található Kosár hivatkozásra kattintva bármikor megtekintheted és módosíthatod a kosarad tartalmát.'],
        ],
    ],
    'nyeremenyjatekok' => [
        'title' => 'Nyereményjátékokról',
        'intro' => 'Fontos tudnivalók a nyereményjátékokkal kapcsolatban.',
        'questions' => [
            ['question' => 'Hol találom az aktuális nyereményjátékokat?', 'answer' => 'Az aktuális játékokat és azok hivatalos szabályait a webshopban közzétett tájékoztatókban keresd.'],
            ['question' => 'Hogyan értesítenek, ha nyertem?', 'answer' => 'A nyertesek értesítésének módját mindig az adott nyereményjáték hivatalos szabályzata tartalmazza.'],
        ],
    ],
    'atveres' => [
        'title' => 'Ne legyél átverve',
        'intro' => 'Néhány egyszerű óvintézkedés az online vásárlás biztonságáért.',
        'questions' => [
            ['question' => 'Hogyan ismerhetem fel a csaló üzeneteket?', 'answer' => 'Légy óvatos a sürgető, gyanús linkeket tartalmazó üzenetekkel, és soha ne add meg jelszavadat vagy bankkártyaadataidat ismeretlen oldalon.'],
            ['question' => 'Mit tegyek, ha gyanús megkeresést kapok?', 'answer' => 'Ne kattints a linkre és ne küldj pénzt vagy személyes adatot. Ellenőrizd a megkeresést a webshop hivatalos elérhetőségein.'],
        ],
    ],
];
$sectionKey = (string)($_GET['section'] ?? 'rolunk');
if (!isset($faqSections[$sectionKey])) $sectionKey = 'rolunk';
$activeFaq = $faqSections[$sectionKey];
?>
<section class="faq-page">
    <header class="faq-header">
        <span class="faq-eyebrow">SEGÍTSÉG ÉS INFORMÁCIÓK</span>
        <h1><?= htmlspecialchars($activeFaq['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($activeFaq['intro'], ENT_QUOTES, 'UTF-8') ?></p>
    </header>
    <nav class="faq-section-links" aria-label="GYIK témakörök">
        <?php foreach ($faqSections as $key => $section): ?>
            <a class="<?= $key === $sectionKey ? 'active' : '' ?>" href="index.php?page=faq&amp;section=<?= urlencode($key) ?>"><?= htmlspecialchars($section['title'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="faq-question-list">
        <?php foreach ($activeFaq['questions'] as $index => $item): ?>
            <details class="faq-question" <?= $index === 0 ? 'open' : '' ?>>
                <summary><?= htmlspecialchars($item['question'], ENT_QUOTES, 'UTF-8') ?></summary>
                <p><?= htmlspecialchars($item['answer'], ENT_QUOTES, 'UTF-8') ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>
