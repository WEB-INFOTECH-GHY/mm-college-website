<?php include 'include/header.php'; ?>

<?php
// ================= API CALL =================

$api_url = "https://api.mmcollegenilbagan.org/api/notices";

$ch = curl_init($api_url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Remove on production if SSL is valid

$response = curl_exec($ch);

if (curl_errno($ch)) {
    $notices = [];
} else {
    $notices = json_decode($response, true);
}

curl_close($ch);

if (!is_array($notices)) {
    $notices = [];
}

$baseUrl = "https://api.mmcollegenilbagan.org";
?>

<!-- NOTICE BOARD SECTION -->

<section style="padding:45px;background:#f7f9fc; margin:30px">

    <div class="container">

        <!-- TITLE -->
        <div style="margin-bottom:25px;">

            <h2 style="
                font-size:30px;
                font-weight:700;
                color:#0f172a;
                margin-bottom:8px;">
                College Notice Board
            </h2>

            <div style="
                width:80px;
                height:3px;
                background:#dbeafe;
                border-radius:10px;">
            </div>

        </div>

        <!-- NOTICE TABLE -->
        <div style="
            background:#ffffff;
            border-radius:10px;
            border:1px solid #edf2f7;
            box-shadow:0 2px 10px rgba(0,0,0,0.03);
            overflow:hidden;">

            <!-- HEADER -->
            <div style="
                display:flex;
                align-items:center;
                background:#f8fafc;
                padding:15px 20px;
                border-bottom:1px solid #edf2f7;
                font-weight:600;
                color:#334155;">

                <div style="width:140px;">
                    Date
                </div>

                <div style="flex:1;">
                    Notice Title
                </div>

                <div style="width:130px;text-align:center;">
                    Download
                </div>

            </div>

            <!-- BODY -->
            <div style="
                max-height:350px;
                overflow-y:auto;">

                <?php if (!empty($notices)): ?>

                    <?php foreach ($notices as $index => $notice): ?>

                        <?php
                        // Skip unpublished notices (extra safety)
                        if (isset($notice['is_published']) && !$notice['is_published']) {
                            continue;
                        }

                        $bg = ($index % 2 == 0) ? '#ffffff' : '#fcfcfc';

                        $title = htmlspecialchars($notice['title']);

                        $date = !empty($notice['notice_date'])
                            ? date('d M Y', strtotime($notice['notice_date']))
                            : '-';

                        $pdf = !empty($notice['pdf_url'])
                            ? $baseUrl . $notice['pdf_url']
                            : '#';
                        ?>

                        <div style="
                            display:flex;
                            align-items:center;
                            padding:16px 20px;
                            border-bottom:1px solid #f1f5f9;
                            background:<?php echo $bg; ?>;">

                            <div style="
                                width:140px;
                                color:#64748b;
                                font-size:14px;">
                                <?php echo $date; ?>
                            </div>

                            <div style="
                                flex:1;
                                color:#1e293b;
                                font-size:15px;
                                font-weight:500;">
                                <?php echo $title; ?>
                            </div>

                            <div style="
                                width:130px;
                                text-align:center;">

                                <?php if ($pdf != '#'): ?>

                                    <a href="<?php echo $pdf; ?>"
                                       target="_blank"
                                       style="
                                            background:#eff6ff;
                                            color:#2563eb;
                                            padding:7px 14px;
                                            border-radius:5px;
                                            text-decoration:none;
                                            font-size:13px;
                                            font-weight:600;">

                                        Download

                                    </a>

                                <?php else: ?>

                                    <span style="
                                        color:#94a3b8;
                                        font-size:13px;">
                                        No PDF
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div style="
                        padding:30px;
                        text-align:center;
                        color:#64748b;">
                        No notices available.
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<?php include 'include/footer.php'; ?>