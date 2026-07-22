    <?php include 'include/header.php' ?>

    <body>
        <!-- header -->

        <main>
            
           <!-- breadcrumb-area -->
        <section class="breadcrumb-area d-flex  p-relative align-items-center" 
            style="
                height:100px !important;;
                min-height:220px !important;
                background-position:center;
                background:
                linear-gradient(rgba(0,0,0,0.55), rgba(154, 67, 67, 0.55)),
                url('images/img/teachers1.jpg');
                background-size:cover;">
              
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-12 col-lg-12">
                            <div class="breadcrumb-wrap text-left">
                                <div class="breadcrumb-title">
                                    <h2 style="background-color:bg-gradient-to-r from-blue-900 to-blue-600">Our Teacher</h2>    
                                    
                                </div>
                            </div>
                        </div>
                        <div class="breadcrumb-wrap2">
                              
                                <nav  style="background-color:bg-gradient-to-r from-blue-900 to-blue-600" >
                                    <ol class="breadcrumb" style="background:linear-gradient(to right, #1e3a8a, #2563eb); color:white;">
                                        <li class="breadcrumb-item"><a href="index.html" style="background-color:bg-gradient-to-r from-blue-900 to-blue-600">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page" style="background-color:bg-gradient-to-r from-blue-900 to-blue-600">Our Teacher</li>
                                    </ol>
                                </nav>
                            </div>
                        
                    </div>
                </div>
        </section>
            <!-- breadcrumb-area-end -->   
       <?php

// ================= API URL =================
$api_url = "https://api.mmcollegenilbagan.org/api/teachers";

// ================= CURL START =================
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// ================= CONVERT JSON =================
$data = json_decode($response, true);

// API returns an array of teachers, each with:
// id, name, designation, photo, created_at, updated_at
$teachers = !empty($data) ? $data : [];

?>

<section class="team-area fix p-relative pt-50" style="background: #f7f9ff;">
    <div class="animations-06"><img src="img/bg/an-img-17.png" alt="an-img-01"></div>
    <div class="container">

        <?php if(!empty($teachers)): ?>

            <div class="row">
                <?php foreach($teachers as $teacher): ?>

                    <div class="col-xl-3 col-md-6">
                        <div class="single-team mb-40">
                            <div class="team-thumb">
                                <div class="brd">
                                   <a href="team-single.php?id=<?php echo $teacher['id']; ?>">
    <img
        src="<?php echo !empty($teacher['photo']) ? 'https://api.mmcollegenilbagan.org/' . ltrim($teacher['photo'], '/') : 'img/team/team09.png'; ?>"
        alt="<?php echo htmlspecialchars($teacher['name']); ?>">
</a>
                                </div>
                            </div>
                            <div class="team-info">
                                <h4><a href="team-single.php?id=<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['name']); ?></a></h4>
                                <p><?php echo !empty($teacher['designation']) ? htmlspecialchars($teacher['designation']) : ''; ?></p>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>

        <?php else: ?>

            <div class="text-center">
                <div style="background:#fff; padding:40px; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                    <h4 style="color:#0f172a; margin-bottom:10px;">No Faculty Found</h4>
                    <p style="color:#64748b; margin:0;">Faculty data will appear here once added.</p>
                </div>
            </div>

        <?php endif; ?>

    </div>
</section>
<?php include 'include/footer.php' ?>