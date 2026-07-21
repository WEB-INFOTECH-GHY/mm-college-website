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
        <!-- team-area start -->
        <section class="team-area fix p-relative pt-50 " style="background: #f7f9ff;  height:400px;">  
                <div class="animations-06"><img src="img/bg/an-img-17.png" alt="an-img-01"></div>
                <div class="container">  

                <div class="row" style="">                   
                        <div class="col-xl-3 col-md-6">
                            <div class="single-team mb-40" >
                                <div class="team-thumb">
                                    <div class="brd">
                                        <a href="team-single.html"> <img src="img/team/team09.png" alt="img"></a>
                                        
                                    </div>
                                </div>
                                <div class="team-info">
                                    <h4><a href="team-single.html">Howard Holmes</a></h4>
                                    <p>CEO & Founder</p>

                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="single-team mb-40" >
                                <div class="team-thumb">
                                    <div class="brd">
                                       <a href="team-single.html"> <img src="img/team/team10.png" alt="img"></a>
                                    </div>                                     
                                </div>
                                <div class="team-info">
                                    <h4><a href="team-single.html">Ella Thompson</a></h4>
                                    <p>Kids Teacher</p>

                                </div>
                            </div>
                        </div>
                       <div class="col-xl-3 col-md-6">
                            <div class="single-team mb-40" >
                                <div class="team-thumb">
                                    <div class="brd">
                                       <a href="team-single.html"> <img src="img/team/team11.png" alt="img"></a>
                                    </div>
                                    
                                </div>
                                <div class="team-info">
                                    <h4><a href="team-single.html">Vincent Cooper</a></h4>
                                    <p>Kids Teacher</p>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-3 col-md-6">
                            <div class="single-team mb-40" >
                                <div class="team-thumb">
                                    <div class="brd">
                                        <a href="team-single.html"> <img src="img/team/team12.png" alt="img"></a>
                                    </div>
                                
                                </div>
                                <div class="team-info">
                                    <h4><a href="team-single.html">Danielle Bryant</a></h4>
                                    <p>Kids Teacher</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
        <!-- team-area end -->


<?php

// ================= API URL =================
$api_url = "http://127.0.0.1:8000/api/faculty";

// ================= CURL START =================
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// ================= EXECUTE API =================
$response = curl_exec($ch);

// ================= CLOSE CURL =================
curl_close($ch);

// ================= CONVERT JSON =================
$data = json_decode($response, true);

// ================= GROUP DATA =================
$departments = [];

if(!empty($data)){

    foreach($data as $teacher){

        $department = $teacher['department'];

        $departments[$department][] = $teacher;
    }
}

?>

<section class="team-area fix p-relative pt-50 pb-50"
    style="background:#f7f9ff;">

    <div class="animations-06">
        <img src="img/bg/an-img-17.png" alt="an-img-01">
    </div>

    <div class="container">


        <?php if(!empty($departments)): ?>

            <?php foreach($departments as $departmentName => $teachers): ?>

                <!-- DEPARTMENT TITLE -->
                <div class="mb-4 mt-5">

                    <div style="
                        display:flex;
                        align-items:center;
                        gap:15px;">

                        <div style="
                            width:70px;
                            height:70px;
                            background:#dbeafe;
                            border-radius:20px;
                            display:flex;
                            align-items:center;
                            justify-content:center;">
                            <i class="fal fa-user-graduate"
                               style="
                                   font-size:30px;
                                   color:#2563eb;"></i>
                        </div>

                        <div>

                            <h3 style="
                                margin:0;
                                font-size:34px;
                                font-weight:800;
                                color:#0f172a;">
                                <?php echo $departmentName; ?>
                            </h3>

                            <p style="
                                margin:5px 0 0;
                                color:#64748b;">
                                Faculty Members of <?php echo $departmentName; ?>
                            </p>

                        </div>

                    </div>

                </div>

                <!-- ROW -->
                <div class="row">

                    <?php foreach($teachers as $teacher): ?>

                        <!-- CARD -->
                        <div class="col-xl-4 col-lg-4 col-md-6">

                            <div class="single-team mb-40" style="
                                background:#fff;
                                border-radius:25px;
                                overflow:hidden;
                                box-shadow:0 10px 35px rgba(0,0,0,0.08);
                                transition:0.4s;
                                height:100%;">

                                <!-- IMAGE -->
                                <div class="team-thumb">

                                    <div class="brd">

                                        <a href="team-single.php?id=<?php echo $teacher['id']; ?>">

                                            <img 
                                                src="<?php echo $teacher['image']; ?>" 
                                                alt="<?php echo $teacher['name']; ?>"
                                                style="
                                                    width:100%;
                                                    height:320px;
                                                    object-fit:cover;"
                                            >

                                        </a>

                                    </div>

                                </div>

                                <!-- CONTENT -->
                                <div class="team-info" style="padding:25px;">

                                    <h4 style="
                                        font-size:24px;
                                        font-weight:700;
                                        margin-bottom:8px;">

                                        <a href="team-single.php?id=<?php echo $teacher['id']; ?>" 
                                           style="
                                                color:#0f172a;
                                                text-decoration:none;">

                                            <?php echo $teacher['name']; ?>

                                        </a>

                                    </h4>

                                    <p style="
                                        color:#2563eb;
                                        font-weight:600;
                                        margin-bottom:8px;">
                                        <?php echo $teacher['designation']; ?>
                                    </p>

                                    <span style="
                                        color:#64748b;
                                        font-size:15px;">
                                        <?php echo $teacher['subject']; ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="text-center">

                <div style="
                    background:#fff;
                    padding:40px;
                    border-radius:20px;
                    box-shadow:0 10px 30px rgba(0,0,0,0.05);">

                    <h4 style="
                        color:#0f172a;
                        margin-bottom:10px;">
                        No Faculty Found
                    </h4>

                    <p style="
                        color:#64748b;
                        margin:0;">
                        Faculty data will appear here once added.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>





            
        </main>
        <!-- main-area-end -->
        <!-- footer -->

        <!-- footer-end -->
		<!-- JS here -->
        <script src="js/vendor/modernizr-3.5.0.min.js"></script>
        <script src="js/vendor/jquery-3.6.0.min.js"></script>
        <script src="js/popper.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/ajax-form.js"></script>
        <script src="js/paroller.js"></script>
        <script src="js/wow.min.js"></script>
        <script src="js/js_isotope.pkgd.min.js"></script>
        <script src="js/imagesloaded.min.js"></script>
        <script src="js/parallax.min.js"></script>
        <script src="js/jquery.waypoints.min.js"></script>
        <script src="js/jquery.counterup.min.js"></script>
        <script src="js/jquery.scrollUp.min.js"></script>
        <script src="js/jquery.meanmenu.min.js"></script>
        <script src="js/parallax-scroll.js"></script>
        <script src="js/jquery.magnific-popup.min.js"></script>
        <script src="js/element-in-view.js"></script>
        <script src="js/main.js"></script>
    </body>

<?php include 'include/footer.php' ?>