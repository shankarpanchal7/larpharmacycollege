<?php include_once("components/header_t.php"); echo '<title>Co-Curricular Activities Gallery - LARCOP</title>'; include_once("components/header_b.php"); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

<style>
    /* ── Co-Curricular Activities Gallery ── */
    .cocurr-grid {
        column-count: 4;
        column-gap: 12px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .cocurr-item {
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

    .cocurr-item:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.20);
        transform: translateY(-3px);
    }

    .cocurr-item img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 10px;
        transition: transform 0.35s ease;
    }

    .cocurr-item:hover img {
        transform: scale(1.04);
    }

    /* zoom icon overlay on hover */
    .cocurr-item::after {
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

    .cocurr-item:hover::after {
        background: rgba(0, 0, 0, 0.28);
    }

    /* Responsive breakpoints */
    @media (max-width: 1152px) {
        .cocurr-grid { column-count: 3; }
    }

    @media (max-width: 768px) {
        .cocurr-grid { column-count: 2; }
    }

    @media (max-width: 500px) {
        .cocurr-grid { column-count: 1; }
    }
</style>

<section id="js--active-sticky">
    <div class="container">

        <h2>Co-Curricular Activities</h2>

        <div class="mb-4">
            <p>
                <strong>Loknete Appasaheb Rajale College of Pharmacy</strong> encourages students to participate
                in a wide range of co-curricular activities to develop skills beyond the classroom. These activities
                foster teamwork, leadership, and overall personality development.
            </p>
        </div>

        <h4 class="mb-3">Co-Curricular Activities Gallery</h4>

        <div class="cocurr-grid">
            <?php
                $gallery_dir = __DIR__ . '/college-storage/gallery/co_curricular/';
                $web_base    = '/college-storage/gallery/co_curricular/';
                $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                // c1_* files first (existing/original), naturally sorted
                $old_files = glob($gallery_dir . 'c1_*');
                if (!$old_files) $old_files = [];
                natsort($old_files);

                // new files next (1 (n).jpeg pattern), naturally sorted
                $new_files = glob($gallery_dir . '1 (*).jpeg');
                if (!$new_files) $new_files = [];
                natsort($new_files);

                // merge: old first, new after
                $all_files = array_merge(array_values($old_files), array_values($new_files));

                if ($all_files) {
                    $index = 1;
                    foreach ($all_files as $file_path) {
                        $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed_ext)) continue;

                        $filename = basename($file_path);
                        $web_path = $web_base . rawurlencode($filename);
                        $caption  = 'Co-Curricular Activities – Photo ' . $index;
                        $alt      = htmlspecialchars('LARCOP Co-Curricular Activities Photo ' . $index, ENT_QUOTES);
                        echo '            <a class="cocurr-item" data-fancybox="cocurr-gallery" href="' . $web_path . '" data-caption="' . htmlspecialchars($caption, ENT_QUOTES) . '">' . "\n";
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
    Fancybox.bind("[data-fancybox='cocurr-gallery']", {
        Toolbar: {
            display: {
                left:  ["infobar"],
                right: ["slideshow", "fullscreen", "thumbs", "close"]
            }
        }
    });
</script>

<?php include_once('components/footer.php'); ?>
