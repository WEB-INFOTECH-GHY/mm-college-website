<?php include 'include/header.php'; ?>

<?php
// ================= API CALL =================

$api_url = "https://api.mmcollegenilbagan.org/api/galleries";

$ch = curl_init($api_url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Remove this on production if SSL is valid

$response = curl_exec($ch);

if (curl_errno($ch)) {
    $gallery = [];
} else {
    $gallery = json_decode($response, true);
}

curl_close($ch);

if (!is_array($gallery)) {
    $gallery = [];
}

// Base URL for images
$imageBase = "https://api.mmcollegenilbagan.org";
?>

<!-- ================= MODERN GALLERY SECTION ================= -->

<section style="
    background:#ffffff;
    padding:60px 0;
">

    <div class="container">

        <!-- SECTION TITLE -->
        <div class="text-center mb-5">

            <h5 style="
                color:#2563eb;
                font-weight:700;
                letter-spacing:2px;
                margin-bottom:15px;">
                CAMPUS GALLERY
            </h5>

            <h2 style="
                font-size:42px;
                font-weight:800;
                color:#0f172a;
                margin-bottom:20px;
                line-height:1.2;
            ">
                College Memories & Moments
            </h2>

            <p style="
                max-width:750px;
                margin:auto;
                color:#64748b;
                font-size:18px;
                line-height:1.9;
            ">
                Explore memorable moments from classrooms,
                events, seminars, sports activities, and campus life.
            </p>

        </div>

        <!-- ================= GALLERY ROW ================= -->

        <div class="row">

            <?php if (!empty($gallery)): ?>

                <?php foreach ($gallery as $item): ?>

                    <?php
                    $image = $imageBase . $item['image_url'];
                    $title = htmlspecialchars($item['title']);
                    $date = date('d M Y', strtotime($item['created_at']));
                    ?>

                    <!-- CARD -->
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">

                        <div style="
                            background:#fff;
                            border-radius:30px;
                            overflow:hidden;
                            box-shadow:0 15px 40px rgba(0,0,0,0.08);
                            transition:0.4s;
                            height:100%;
                        "

                        onmouseover="
                            this.style.transform='translateY(-10px)';
                            this.style.boxShadow='0 25px 50px rgba(0,0,0,0.12)';
                        "

                        onmouseout="
                            this.style.transform='translateY(0px)';
                            this.style.boxShadow='0 15px 40px rgba(0,0,0,0.08)';
                        "
                        >

                            <!-- IMAGE -->
                            <div style="
                                position:relative;
                                overflow:hidden;
                            ">

                                <img
                                    src="<?php echo $image; ?>"
                                    alt="<?php echo $title; ?>"
                                    style="
                                        width:100%;
                                        height:320px;
                                        object-fit:cover;
                                        transition:0.5s;
                                    "
                                >

                                <!-- OVERLAY -->
                                <div style="
                                    position:absolute;
                                    inset:0;
                                    background:linear-gradient(
                                        to top,
                                        rgba(15,23,42,0.85),
                                        rgba(15,23,42,0.1)
                                    );
                                "></div>

                                <!-- CATEGORY -->
                                <div style="
                                    position:absolute;
                                    top:20px;
                                    left:20px;
                                    z-index:2;
                                ">

                                    <span style="
                                        background:#2563eb;
                                        color:white;
                                        padding:8px 16px;
                                        border-radius:50px;
                                        font-size:13px;
                                        font-weight:600;
                                    ">
                                        Campus Life
                                    </span>

                                </div>

                                <!-- TITLE -->
                                <div style="
                                    position:absolute;
                                    bottom:25px;
                                    left:25px;
                                    right:25px;
                                    z-index:2;
                                ">

                                    <h4 style="
                                        color:white;
                                        font-size:24px;
                                        font-weight:700;
                                        margin-bottom:10px;
                                        line-height:1.4;">
                                        <?php echo $title; ?>
                                    </h4>

                                    <p style="
                                        color:rgba(255,255,255,0.8);
                                        margin:0;
                                        font-size:14px;
                                    ">
                                        Uploaded on <?php echo $date; ?>
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <div class="alert alert-warning">
                        No gallery images available.
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include 'include/footer.php'; ?>