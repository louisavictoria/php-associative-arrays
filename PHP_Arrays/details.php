<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKZOO Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #fff;
            padding: 50px 0;
            min-height: 100vh;
        }

        .detail-container {
            background: var(--skz-color-transparent, rgba(255, 255, 255, 0.2));
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border-radius: 10px;
            padding: 30px;
        }

        .detail-glass-box {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 10px;
        }

        .detail-glass-box p,
        .detail-glass-box h5,
        .detail-glass-box ul {
            margin-bottom: 0;
            color: #fff;
        }

        .detail-glass-box ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        .skz-image-container {
            width: 180px;
            height: 180px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 4px solid rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        @media (min-width: 576px) {
            .skz-image-container {
                width: 220px;
                height: 220px;
            }
        }

        @media (min-width: 992px) {
            .skz-image-container {
                width: 300px;
                height: 300px;
            }
        }

        .detail-label-dynamic {
            color: var(--skz-color) !important;
            font-weight: 600;
        }

        .btn-buy-solid {
            background-color: var(--skz-color);
            border-color: var(--skz-color);
            color: #000;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-buy-solid:hover {
            background-color: var(--skz-color-darker);
            border-color: var(--skz-color-darker);
            color: #000;
        }

        .btn-add-cart-outline {
            background-color: transparent;
            border-color: var(--skz-color);
            color: var(--skz-color);
            font-weight: bold;
        }

        .btn-add-cart-outline:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #fff;
            color: #fff;
        }

        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: #fff;
            color: #fff;
        }

        .text-shadow-lg {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>

<body>
<?php
function darken_color($hex, $percent) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    $r = max(0, min(255, $r - $percent));
    $g = max(0, min(255, $g - $percent));
    $b = max(0, min(255, $b - $percent));

    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

function hex_to_rgba($hex, $alpha) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    return "rgba($r, $g, $b, $alpha)";
}

// UPDATED SKZOO ITEMS ARRAY WITH ALL ITEMS FROM index.php
$skz_items = [
    [
        'id' => 'wolfchan',
        'name' => 'WOLFCHAN',
        'image' => 'images/wolfchan.jpg',
        'full_description' => 'Bang Chan’s SKZOO character, Wolf Chan, embodies the powerful and reliable leader. This plush is highly collectible and comes with an exclusive photocard set.',
        'price' => '1,800.00',
        'rarity' => 'Limited Edition / Leader Pack',
        'appearance' => ['Black Fur', 'Red Scarf', 'Sharp Teeth', 'High Quality Stitching'],
        'color' => '#f2b8c5',
    ],
    [
        'id' => 'leebit',
        'name' => 'LEEBIT',
        'image' => 'images/leebit.jpg',
        'full_description' => 'Lee Know’s Leebit! The playful rabbit is a fan favorite, featuring soft blue fur and signature round ears. Perfect for hugging!',
        'price' => '1,800.00',
        'rarity' => 'Dancer Line Exclusive',
        'appearance' => ['Blue Fur', 'Round Ears', 'Pink Nose', 'Soft Cotton Fill'],
        'color' => '#a7d9f7',
    ],
    [
        'id' => 'jiniret',
        'name' => 'JINIRET',
        'image' => 'images/jiniret.jpg',
        'full_description' => 'Jiniret, the dancing ferret, looking stylish with his signature heart nose. Jiniret represents the visual and artistic flair of the team, captivating everyone with his moves.',
        'price' => '1,900.00',
        'rarity' => 'Visuals Exclusive',
        'appearance' => ['Heart Nose', 'Soft Fur', 'Stylish Look', 'High Quality Stitching'],
        'color' => '#ffc0cb',
    ],
    [
        'id' => 'hanquokka',
        'name' => 'HANQUOKKA',
        'image' => 'images/hanquokka.jpg',
        'full_description' => 'Hanquokka, the cheerful quokka, always ready with a witty remark or a powerful rap. His energy is infectious, balancing both rap and vocal talent.',
        'price' => '3,900.00',
        'rarity' => 'Rapper Line Exclusive',
        'appearance' => ['Big Cheeks', 'Cheerful Smile', 'Powerful Energy', 'Soft Cotton Fill'],
        'color' => '#fce59c',
    ],
    [
        'id' => 'bbokari',
        'name' => 'BBOKARI',
        'image' => 'images/bbokari.jpg',
        'full_description' => 'Bbokari, the sunny chick, bringing smiles and bright vocals to the group. He is the sunshine of the team, known for his deep voice and infectious laughter.',
        'price' => '2,500.00',
        'rarity' => 'Vocal Line Exclusive',
        'appearance' => ['Yellow Feathers', 'Sunny Smile', 'Deep Voice', 'High Quality Stitching'],
        'color' => '#9ee0a1',
    ],
    [
        'id' => 'puppym',
        'name' => 'PUPPYM',
        'image' => 'images/puppym.jpg',
        'full_description' => 'PuppyM, the cute puppy, with visuals that can melt any fan’s heart. He’s the vocal powerhouse with a playful, yet loyal personality.',
        'price' => '4,500.00',
        'rarity' => 'Vocal Line Exclusive',
        'appearance' => ['Large Eyes', 'Cute Face', 'Playful Personality', 'Soft Cotton Fill'],
        'color' => '#d0b9e8',
    ],
    [
        'id' => 'dwaekki',
        'name' => 'DWAEKKI',
        'image' => 'images/dwaekki.jpg',
        'full_description' => 'Dwaekki, the talented pig-rabbit, a producer powerhouse with a unique charm. He masterfully blends cute visuals with dark, powerful rap production.',
        'price' => '1,500.00',
        'rarity' => 'Producer Pack',
        'appearance' => ['Pig Nose', 'Bunny Ears', 'Unique Charm', 'High Quality Stitching'],
        'color' => '#ff9999',
    ],
    [
        'id' => 'foxiny',
        'name' => 'FOXI.NY',
        'image' => 'images/foxiny.jpg',
        'full_description' => 'FoxI.Ny, the adorable fox, the youngest member with a beautiful voice. Despite being the *maknae*, he carries a mature and sweet vocal tone.',
        'price' => '2,800.00',
        'rarity' => 'Maknae Line Exclusive',
        'appearance' => ['Fox Tail', 'Sweet Vocal', 'Mature Tone', 'Soft Cotton Fill'],
        'color' => '#f2e8c5',
    ],
];

$item_id = $_GET['id'] ?? null;

$found = null;
$item_color = '#ffffff';
$item_color_darker = '#cccccc';
$item_color_transparent = 'rgba(255, 255, 255, 0.2)';

foreach ($skz_items as $skz_item) {
    if ($skz_item['id'] === $item_id) {
        $found = $skz_item;
        $item_color = $found['color'];
        $item_color_darker = darken_color($item_color, 40);
        $item_color_transparent = hex_to_rgba($item_color, 0.2);
        break;
    }
}
?>

<div class="container detail-container"
     style="--skz-color: <?= $item_color ?>;
            --skz-color-darker: <?= $item_color_darker ?>;
            --skz-color-transparent: <?= $item_color_transparent ?>;">
    <div class="row">

        <?php if ($found): ?>
            <h2 class="mb-4 text-shadow-lg text-center text-md-start"
                style="color: <?= $item_color ?> !important;">
                SKZOO Detail: <?= $found['name'] ?>
            </h2>

            <div class="col-lg-5 text-center">
                <div class="skz-image-container">
                    <img src="<?= $found['image'] ?>" alt="<?= $found['name'] ?>" class="skz-image-large img-fluid">
                </div>

                <div class="d-grid gap-2 mb-4 mb-md-0">
                    <button class="btn btn-buy-solid btn-lg">
                        Buy (₱<?= $found['price'] ?>)
                    </button>
                    <button class="btn btn-add-cart-outline btn-lg">
                        Add To Cart
                    </button>
                </div>
            </div>

            <div class="col-lg-7 mt-4 mt-lg-0">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="detail-glass-box text-start">
                            <p class="small detail-label-dynamic mb-1">SKZOO ID</p>
                            <p class="fw-bold"><?= strtoupper($found['id']) ?></p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-glass-box text-start">
                            <p class="small detail-label-dynamic mb-1">Rarity</p>
                            <p class="fw-bold"><?= $found['rarity'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="detail-glass-box text-start">
                    <h5 class="fw-bold mb-2">Description:</h5>
                    <p><?= $found['full_description'] ?></p>
                </div>

                <div class="detail-glass-box text-start">
                    <h5 class="fw-bold mb-2">Appearance:</h5>
                    <ul>
                        <?php foreach ($found['appearance'] as $feature): ?>
                            <li><?= $feature ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-danger" role="alert">
                Item with ID "<?= htmlspecialchars($item_id) ?>" not found. Please check the URL ID.
            </div>
        <?php endif; ?>

        <div class="mt-4 text-center text-md-start">
            <a href="index.php" class="btn btn-secondary">← Back to SKZOO Listing</a>
        </div>
    </div>
</div>

</body>
</html>