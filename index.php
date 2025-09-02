<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - Nur Rokhman</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f2f5;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .cv-container {
            background-color: #fff;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            overflow: hidden; /* For rounded corners */
        }
        
        /* Header Section */
        .header {
            background-color: #2c3e50; /* Dark blue/grey */
            color: #fff;
            padding: 40px;
            text-align: center;
            position: relative;
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 2.8em;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .header .subtitle {
            font-size: 1.2em;
            font-weight: 300;
            margin-top: 5px;
            opacity: 0.9;
        }
        .contact-info {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .contact-info span {
            display: flex;
            align-items: center;
            font-size: 0.95em;
            font-weight: 300;
        }
        .contact-info span:before {
            content: '•'; /* Bullet point for separation */
            margin: 0 8px;
            color: rgba(255, 255, 255, 0.5);
        }
        .contact-info span:first-child:before {
            content: none;
        }

        /* Main Content Area */
        .main-content {
            display: flex;
            flex-direction: column; /* Stacks sections vertically */
            padding: 30px 40px;
            gap: 30px;
        }
        
        /* Section Styling */
        .section {
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .section:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .section h2 {
            font-size: 1.8em;
            color: #2c3e50; /* Dark blue/grey */
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db; /* Blue accent */
        }
        
        /* Experience & Education List */
        .item {
            margin-bottom: 25px;
        }
        .item:last-child {
            margin-bottom: 0;
        }
        .item h3 {
            font-size: 1.3em;
            margin: 0 0 5px 0;
            color: #34495e; /* Slightly lighter dark blue */
        }
        .item .sub-info {
            font-size: 0.95em;
            color: #7f8c8d; /* Grey */
            margin-bottom: 10px;
            display: block;
        }
        .item ul {
            list-style-type: disc;
            padding-left: 25px;
            margin-top: 10px;
        }
        .item ul li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
        .item p {
            margin: 0;
            line-height: 1.5;
        }

        /* Skills */
        .skills-list {
            list-style-type: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .skills-list li {
            background-color: #ecf0f1; /* Light grey */
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9em;
            color: #555;
            font-weight: 400;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
                padding: 20px 25px;
            }
            .header {
                padding: 30px 20px;
            }
            .header h1 {
                font-size: 2.2em;
            }
            .header .subtitle {
                font-size: 1em;
            }
            .section h2 {
                font-size: 1.5em;
            }
            .contact-info {
                flex-direction: column;
                gap: 5px;
            }
            .contact-info span:before {
                content: none;
            }
        }
    </style>
</head>
<body>

    <div class="cv-container">
        <?php
        // --- Data CV ---
        $nama = "Nur Rokhman";
        $jabatan = "Tatat Usaha (TU)";
        $foto_profil = "foto.jpeg"; 
        $alamat = "Jl. Cendarawasih No. 23, Gegesik Lor";
        $telepon = "+62 8562 4237 691";
        $email = "rokhmann62@gmail.com";
        $linkedin = "linkedin.com/in/rokhman";
        
        $ringkasan = "Seseorang yang mengatur Tata Usaha di sekolahan ";

        $pengalaman_kerja = [
            [
                "jabatan" => "Tata Usaha",
                "perusahaan" => "SMK NASYRUL ULUM GEGESIK",
                "periode" => "Januari 2023 - Sekarang",
                "deskripsi" => "Membantu Perkembangan Tata Usaha di Sekolahan",
        
            ],
            [
                "jabatan" => "Pengembang Frontend",
                "perusahaan" => "Creative Digital Agency",
                "periode" => "Maret 2017 - Desember 2019",
                "deskripsi" => "Bertanggung jawab atas pengembangan antarmuka pengguna untuk berbagai klien.",
                "pencapaian" => [
                    "Membangun 10+ website responsif menggunakan HTML, CSS, dan JavaScript.",
                    "Berkontribusi pada perancangan UX/UI untuk proyek-proyek utama."
                ]
            ]
        ];

        $pendidikan = [
            [
                "jurusan" => " Teknik Komputer jaringan",
                "universitas" => "SMK AS SALAM GEGESIK",
                "tahun" => "2019"
            ],
            
        ];

        $keahlian_teknis = [
            "PHP (Laravel, CodeIgniter)", "JavaScript (React, Vue.js)", "HTML5", "CSS3 (Sass, Bootstrap)", 
            "MySQL", "PostgreSQL", "RESTful API", "Git", "Docker", "AWS (dasar)"
        ];

        $keahlian_non_teknis = [
            "Manajemen Proyek", "Komunikasi Efektif", "Penyelesaian Masalah", "Kerja Tim", "Mentoring"
        ];
        // --- Akhir Data CV ---
        ?>

        <div class="header">
            <img src="<?php echo $foto_profil; ?>" alt="Foto Profil <?php echo $nama; ?>" class="profile-photo">
            <h1><?php echo $nama; ?></h1>
            <p class="subtitle"><?php echo $jabatan; ?></p>
            <div class="contact-info">
                <span><?php echo $alamat; ?></span>
                <span><?php echo $telepon; ?></span>
                <span><a href="mailto:<?php echo $email; ?>" style="color:white; text-decoration:none;"><?php echo $email; ?></a></span>
                <span><a href="https://<?php echo $linkedin; ?>" target="_blank" style="color:white; text-decoration:none;"><?php echo $linkedin; ?></a></span>
            </div>
        </div>

        <div class="main-content">
            <div class="section">
                <h2>Ringkasan</h2>
                <p><?php echo $ringkasan; ?></p>
            </div>

            <div class="section">
                <h2>Pengalaman Kerja</h2>
                <?php foreach ($pengalaman_kerja as $exp) { ?>
                    <div class="item">
                        <h3><?php echo $exp['jabatan']; ?></h3>
                        <span class="sub-info"><?php echo $exp['perusahaan']; ?> | <?php echo $exp['periode']; ?></span>
                        <p><?php echo $exp['deskripsi']; ?></p>
                        <?php if (!empty($exp['pencapaian'])) { ?>
                            <ul>
                                <?php foreach ($exp['pencapaian'] as $achieve) { ?>
                                    <li><?php echo $achieve; ?></li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="section">
                <h2>Pendidikan</h2>
                <?php foreach ($pendidikan as $edu) { ?>
                    <div class="item">
                        <h3><?php echo $edu['jurusan']; ?></h3>
                        <span class="sub-info"><?php echo $edu['universitas']; ?> | <?php echo $edu['tahun']; ?></span>
                    </div>
                <?php } ?>
            </div>

            <div class="section">
                <h2>Keahlian Teknis</h2>
                <ul class="skills-list">
                    <?php foreach ($keahlian_teknis as $skill) { ?>
                        <li><?php echo $skill; ?></li>
                    <?php } ?>
                </ul>
            </div>

            <div class="section">
                <h2>Keahlian Non-Teknis</h2>
                <ul class="skills-list">
                    <?php foreach ($keahlian_non_teknis as $skill) { ?>
                        <li><?php echo $skill; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>

</body>
</html>