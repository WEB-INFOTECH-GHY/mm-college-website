<?php include 'include/header.php'; ?>

<?php

//=====================================
// FETCH ACHIEVEMENTS FROM API
//=====================================

$api = "https://api.mmcollegenilbagan.org/api/achievements";

$ch = curl_init($api);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    $achievements = [];
} else {
    $achievements = json_decode($response, true);
}

curl_close($ch);

if (!is_array($achievements)) {
    $achievements = [];
}

$imageBase = "https://api.mmcollegenilbagan.org";

?>

<style>

.achievement-section{
    padding:80px 0;
    background:#f8fafc;
}

.achievement-heading{
    text-align:center;
    margin-bottom:60px;
}

.achievement-heading span{
    display:inline-block;
    color:#2563eb;
    font-size:15px;
    font-weight:700;
    letter-spacing:2px;
    text-transform:uppercase;
    margin-bottom:12px;
}

.achievement-heading h2{
    font-size:42px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:18px;
}

.achievement-heading p{
    max-width:760px;
    margin:auto;
    color:#64748b;
    font-size:17px;
    line-height:1.8;
}

.achievement-card{
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    border:1px solid #edf2f7;
    box-shadow:0 10px 35px rgba(15,23,42,.08);
    transition:.35s;
    height:100%;
}

.achievement-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 45px rgba(0,0,0,.12);
}

.achievement-image{
    position:relative;
    overflow:hidden;
}

.achievement-image img{
    width:100%;
    height:260px;
    object-fit:cover;
    transition:.6s;
}

.achievement-card:hover img{
    transform:scale(1.08);
}

.achievement-points{
    position:absolute;
    top:18px;
    right:18px;
    background:#2563eb;
    color:#fff;
    font-size:14px;
    font-weight:700;
    padding:8px 16px;
    border-radius:50px;
    box-shadow:0 10px 20px rgba(37,99,235,.35);
}

.achievement-body{
    padding:28px;
}

.achievement-body h3{
    font-size:24px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:15px;
}

.achievement-body p{
    color:#64748b;
    line-height:1.8;
    margin:0;
}

.no-achievement{
    background:#fff;
    border-radius:20px;
    padding:80px 20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.no-achievement h3{
    color:#0f172a;
    font-weight:700;
}

.no-achievement p{
    color:#64748b;
    margin-top:10px;
}

@media(max-width:991px){

    .achievement-heading h2{
        font-size:34px;
    }

}

@media(max-width:767px){

    .achievement-section{
        padding:60px 0;
    }

    .achievement-heading{
        margin-bottom:40px;
    }

    .achievement-heading h2{
        font-size:28px;
    }

    .achievement-heading p{
        font-size:15px;
    }

    .achievement-image img{
        height:220px;
    }

    .achievement-body{
        padding:22px;
    }

    .achievement-body h3{
        font-size:20px;
    }

}

</style>

<section class="achievement-section">

    <div class="container">

        <div class="achievement-heading">

            <span>Our Achievements</span>

            <h2>Celebrating Excellence & Success</h2>

            <p>
                Discover the remarkable accomplishments, recognitions, and milestones
                that reflect our institution's commitment to academic excellence,
                innovation, and holistic development.
            </p>

        </div>

        <div class="row">

            <?php if(!empty($achievements)): ?>

                <?php foreach($achievements as $item): ?>

                    <?php

                    $image = $imageBase . $item['img_url'];

                    $name = htmlspecialchars($item['name']);

                    $description = !empty($item['description'])
                        ? htmlspecialchars($item['description'])
                        : '';

                    $points = isset($item['points']) ? (int)$item['points'] : 0;

                    ?>

                    <div class="col-lg-4 col-md-6 mb-4">

                        <div class="achievement-card">

                            <div class="achievement-image">

                                <img
                                    src="<?php echo $image; ?>"
                                    alt="<?php echo $name; ?>"
                                >

                                <?php if($points > 0): ?>

                                    <div class="achievement-points">
                                        ⭐ <?php echo $points; ?> Points
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="achievement-body">

                                <h3><?php echo $name; ?></h3>

                                <?php if(!empty($description)): ?>

                                    <p>
                                        <?php echo $description; ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="no-achievement">

                        <h3>No Achievements Available</h3>

                        <p>
                            Achievements will be published here soon.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include 'include/footer.php'; ?>