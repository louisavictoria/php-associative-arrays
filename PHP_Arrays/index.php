<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKZOO Merch Listing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: #000;
            padding-top: 50px; 
            min-height: 100vh;
        }

        .row { 
            margin-bottom: 5px; 
        } 
        
        .skz-card { 
            margin-bottom: 10px; 
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4); 
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            border-radius: 10px;
            background-color: transparent !important; 
            overflow: hidden; 
            position: relative; 
            padding-bottom: 15px; 
        } 

        .skz-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.6; 
            z-index: -1; 
            border-radius: 10px; 
            background: var(--pseudo-background, rgba(255, 255, 255, 0.2)); 
        }
        
        .skz-card .card-body {
            background-color: transparent !important;
            color: #fff; 
            position: relative; 
            z-index: 1;
            padding: 15px; 
        }
        
        .skz-image-container {
            width: 150px;
            height: 150px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px auto; 
            border-radius: 50%; 
            border: 3px solid rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.2); 
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); 
        }

        .skz-image { 
            max-width: 100%; 
            max-height: 100%;
            height: auto; 
            object-fit: contain; 
            border-radius: 0; 
            border: none;
        } 

        .text-glass-box {
            background: rgba(255, 255, 255, 0.15); 
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 10px;
            text-align: center;
        }
        
        .text-glass-box h5,
        .text-glass-box p {
            margin: 0;
            color: #fff;
        }
        
        .card-title-naked {
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 10px; 
            color: #fff;
        }

        .card-price-naked {
            font-size: 1em;
            font-weight: 600;
            color: #fff;
            margin-bottom: 10px;
        }
        
        .scrollable-description {
            max-height: 60px; 
            overflow-y: auto; 
            padding: 0 5px; 
            font-size: 0.9em;
            text-align: left;
        }
        
        .scrollable-description p {
            margin-bottom: 0;
            color: #eee;
        }
        
        .scrollable-description::-webkit-scrollbar {
            width: 5px;
        }
        .scrollable-description::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .text-white { color: #fff !important; } 
        .text-shadow-lg { text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); }

        .btn-detail-custom {
            background-color: #79c546; 
            border: 1px solid #79c546; 
            color: #fff;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-top: 5px !important; 
        }
        .btn-detail-custom:hover {
            background-color: #6aaa3f; 
            border-color: #6aaa3f;
            color: #fff;
        }
    </style>
</head>
<body>

<?php
$skz_items = [
    [
        'id' => 'wolfchan',
        'name' => 'WOLFCHAN',
        'image' => 'images/wolfchan.jpg', 
        'description' => 'The leader, Wolf Chan, in his adorable puppy suit, ready to guide the pack. Wolf Chan is the charismatic and trustworthy leader, always ensuring the pack stays together.',
        'price' => '1,100',
        'color' => '#f2b8c5', 
    ],
    [
        'id' => 'leebit',
        'name' => 'LEEBIT',
        'image' => 'images/leebit.jpg',
        'description' => 'Leebit, the charismatic rabbit, known for his amazing dance moves and bright energy. He brings a unique blend of sass and softness to the group.',
        'price' => '1,800',
        'color' => '#a7d9f7', 
    ],
    [
        'id' => 'jiniret',
        'name' => 'JINIRET',
        'image' => 'images/jiniret.jpg',
        'description' => 'Jiniret, the dancing ferret, looking stylish with his signature heart nose. Jiniret represents the visual and artistic flair of the team, captivating everyone with his moves.',
        'price' => '1,900',
        'color' => '#ffc0cb',
    ],
    [
        'id' => 'hanquokka',
        'name' => 'HANQUOKKA',
        'image' => 'images/hanquokka.jpg',
        'description' => 'Hanquokka, the cheerful quokka, always ready with a witty remark or a powerful rap. His energy is infectious, balancing both rap and vocal talent.',
        'price' => '3,900',
        'color' => '#fce59c', 
    ],
    [
        'id' => 'bbokari',
        'name' => 'BBOKARI',
        'image' => 'images/bbokari.jpg', 
        'description' => 'Bbokari, the sunny chick, bringing smiles and bright vocals to the group. He is the sunshine of the team, known for his deep voice and infectious laughter.',
        'price' => '2,500',
        'color' => '#9ee0a1',
    ],
    [
        'id' => 'puppym',
        'name' => 'PUPPYM',
        'image' => 'images/puppym.jpg', 
        'description' => 'PuppyM, the cute puppy, with visuals that can melt any fan’s heart. He’s the vocal powerhouse with a playful, yet loyal personality.',
        'price' => '4,500',
        'color' => '#d0b9e8', 
    ],
    [
        'id' => 'dwaekki',
        'name' => 'DWAEKKI',
        'image' => 'images/dwaekki.jpg', 
        'description' => 'Dwaekki, the talented pig-rabbit, a producer powerhouse with a unique charm. He masterfully blends cute visuals with dark, powerful rap production.',
        'price' => '1,500',
        'color' => '#ff9999',
    ],
    [
        'id' => 'foxiny',
        'name' => 'FOXI.NY',
        'image' => 'images/foxiny.jpg', 
        'description' => 'FoxI.Ny, the adorable fox, the youngest member with a beautiful voice. Despite being the *maknae*, he carries a mature and sweet vocal tone.',
        'price' => '2,800',
        'color' => '#f2e8c5',
    ],
];
?>

<div class="container">
    <h2 class="text-center mb-4 text-white text-shadow-lg">SKZOO Merch Listing</h2>
    <div class="row">
        
        <?php 
        foreach ($skz_items as $skz_item): 
        ?>
            <div class="col-6 col-md-3">
                <div class="card skz-card text-center border-0" style="--card-color: <?php echo $skz_item['color']; ?>;">
                    <div class="card-body">
                        
                        <div class="skz-image-container">
                            <img src="<?php echo $skz_item['image']; ?>" alt="<?php echo $skz_item['name']; ?>" class="skz-image img-fluid">
                        </div>
                        
                        <h5 class="card-title-naked"><?php echo $skz_item['name']; ?></h5>
                        
                        <div class="text-glass-box">
                            <div class="scrollable-description">
                                <p class="card-text"><?php echo $skz_item['description']; ?></p>
                            </div>
                        </div>
                        
                        <p class="card-price-naked">Price: ₱<?php echo $skz_item['price']; ?></p>
                        
                        <a href="details.php?id=<?php echo $skz_item['id']; ?>" class="btn btn-detail-custom w-100 mt-2">DETAIL</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const skzCards = document.querySelectorAll('.skz-card');
        skzCards.forEach(card => {
            const cardColor = card.style.getPropertyValue('--card-color');
            if (cardColor) {
                card.style.setProperty('--pseudo-background', cardColor);
            }
        });
    });
</script>

<style>
    .skz-card::before {
        background: var(--pseudo-background, rgba(255, 255, 255, 0.2)); 
    }
</style>

</body>
</html>