<?php include 'include/header.php' ?>

<!-- ================= MODERN GALLERY SECTION ================= -->
<?php

// ================= API CALL =================

$api_url = "http://127.0.0.1:8000/api/gallery";

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

curl_close($ch);

// CONVERT JSON
$gallery = json_decode($response, true);

// FALLBACK
if(!$gallery){
    $gallery = [];
}

?>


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

            <?php for($i = 1; $i <= 8; $i++): ?>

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
                                src="images/img/classroom.jpeg"
                                alt="gallery"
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
                                    College Event & Activities
                                </h4>

                                <p style="
                                    color:rgba(255,255,255,0.8);
                                    margin:0;
                                    font-size:14px;
                                ">
                                    M.M College Campus Gallery
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>

<?php include 'include/footer.php' ?>