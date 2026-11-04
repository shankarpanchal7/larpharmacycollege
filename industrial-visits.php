<?php include_once("components/header_t.php"); echo '<title>Industrial / Field Visits Gallery - LARCOP</title>'; include_once("components/header_b.php"); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

<style>
    /* ── Industrial Visits Gallery ── */
    .indvisit-grid {
        column-count: 4;
        column-gap: 12px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .indvisit-item {
        break-inside: avoid;
        margin-bottom: 12px;
        display: block;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.10);
        transition: box-shadow 0.3s ease, transform 0.25s ease;
        background: #eeeeee;
    }

    .indvisit-item:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.20);
        transform: translateY(-3px);
    }

    .indvisit-item img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 10px;
        transition: transform 0.35s ease;
    }

    .indvisit-item:hover img {
        transform: scale(1.04);
    }

    /* zoom icon overlay on hover */
    .indvisit-item::after {
        content: '\f00e';
        font-family: FontAwesome;
        font-size: 1.5rem;
        color: #fff;
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0);
        border-radius: 10px;
        transition: background 0.3s ease;
        pointer-events: none;
    }

    .indvisit-item:hover::after {
        background: rgba(0, 0, 0, 0.28);
    }

    /* Responsive breakpoints */
    @media (max-width: 1152px) {
        .indvisit-grid { column-count: 3; }
    }

    @media (max-width: 768px) {
        .indvisit-grid { column-count: 2; }
    }

    @media (max-width: 500px) {
        .indvisit-grid { column-count: 1; }
    }
</style>

<section id="js--active-sticky">
    <div class="container">

        <h2>Industrial / Field Visits</h2>

        <div class="mb-4">
            <p>
                <strong>Loknete Appasaheb Rajale College of Pharmacy</strong> organises industrial and field visits
                to give students hands-on exposure to pharmaceutical industries, research institutes, and healthcare
                facilities. These visits bridge the gap between academic learning and real-world practice.
            </p>
        </div>

        <h4 class="mb-3">Industrial / Field Visits Gallery</h4>

        <div class="indvisit-grid">
            <?php
                $gallery_dir = __DIR__ . '/img/industrial-visits/';
                $web_base    = '/img/industrial-visits/';
                $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                $files = glob($gallery_dir . '*');
                if ($files) {
                    natsort($files);
                    $index = 1;
                    foreach ($files as $file_path) {
                        $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed_ext)) continue;

                        $filename = basename($file_path);
                        $web_path = $web_base . rawurlencode($filename);
                        $caption  = 'Industrial / Field Visit – Photo ' . $index;
                        $alt      = htmlspecialchars('LARCOP Industrial Visit Photo ' . $index, ENT_QUOTES);
                        echo '            <a class="indvisit-item" data-fancybox="indvisit-gallery" href="' . $web_path . '" data-caption="' . htmlspecialchars($caption, ENT_QUOTES) . '">' . "\n";
                        echo '                <img src="' . $web_path . '" alt="' . $alt . '" loading="lazy">' . "\n";
                        echo '            </a>' . "\n";
                        $index++;
                    }
                } else {
                    echo '<p class="text-muted">No images found.</p>';
                }
            ?>
        </div>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    Fancybox.bind("[data-fancybox='indvisit-gallery']", {
        Toolbar: {
            display: {
                left:  ["infobar"],
                right: ["slideshow", "fullscreen", "thumbs", "close"]
            }
        }
    });
</script>

<?php include_once('components/footer.php'); ?>
