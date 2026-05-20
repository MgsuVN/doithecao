                    </div>
                </div>
            </div>
        </div>
    </div>
<footer id="footer" class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-3 my-4">
                   <div class="footer-item">
                    <strong class="text-bold">
                        <?=$IULA->site('tencongty');?>
                    </strong>
                    <div class="footer-item_text">
                        <?=$IULA->site('linhvuc');?>
                    </div>
                </div>
            </div>

<?php
foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `menu_type` = 'footer' ORDER BY stt") as $row )
{ 
?>
<?php if($row['level'] == 'cha'){
?>
            <div class="col-md-3 col-6 my-4">
            <div class="footer-item">
                <div class="footer-item_title">
                    <?=$row['ten'];?> 
                </div>
                <div class="footer-item_list">
                    <ul class="list-unstyled mb-0">
             <?php
                foreach($IULA->get_list("SELECT * FROM `menu` WHERE `trangthai` = 'ON' AND `level` = '".$row['id']."' ORDER BY stt") as $row2 )
                { 
            ?>
                        <li>
                            <a href="<?= strpos($row2['url'], 'http') === 0 ? $row2['url'] : BASE_URL('') . $row2['url']; ?>"><?=$row2['ten'];?></a>
                        </li>
            <?php
                }
            ?>
                    </ul>
                </div>
            </div>
        </div>
<?php } ?>
<?php } ?>
 <div class="col-md-3 my-4">
        <div class="footer-item">
            <div class="footer-item_title">
                Liên hệ
            </div>
            <div class="footer-item_info">
                <p>
                    <i class="fas fa-phone-alt"></i>
                   <?=$IULA->site('hotline');?>

                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                 <?=$IULA->site('email');?>
                </p>

                <p class="mt-3 d-flex align-items-center justify-content-start footer-item_info__social">
                    <a href="<?=$IULA->site('facebook');?>">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?=$IULA->site('facebook');?>">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="<?=$IULA->site('telegram');?>">
                        <i class="fab fa-telegram"></i>
                    </a>
                </p>
            </div>
        </div>
    </div>
   

</div>
</div>
</div>
</div>
</div>
</div>
 <div class="footer-bottom">
        <div class="container">
            <div class="row row-5 align-items-center">
                <div class="col-6">
                    <a href="#" class="footer-bottom_copyright">&copy;<?=$IULA->site('copyright');?></a>
                </div>
               <div class="col-6">
                    <div class="footer-dropdown d-flex align-items-center justify-content-end">

                                                                           <div class="nav-tools leading-0 flex items-center space-x-3 rtl:space-x-reverse lg:space-x-5">
        <div class="leading-0 relative">
            <div id="google_translate_element" class="gtranslate_wrapper"></div>
        </div>
    </div>
            </div>
        </div>
    </div>
</footer>

<?php
    // Floating contact menu (paimon-menu redesign)
    $hotlineRaw = (string)$IULA->site('hotline');
    $zaloPhone = preg_replace('/\D+/', '', $hotlineRaw);
    $facebookUrl = (string)$IULA->site('facebook');
    $telegramUrl = (string)$IULA->site('telegram');
?>

<style>
    /* Floating "Liên hệ" button - bottom right */
    .paimon-fab {
        position: fixed;
        right: 18px;
        bottom: 30px;
        z-index: 9999;
        font-family: inherit;
    }

    .paimon-fab__main {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        border: 0;
        cursor: pointer;
        background: linear-gradient(135deg, #ff6a00 0%, #ff2d55 55%, #7c3aed 100%);
        color: #fff;
        box-shadow: 0 18px 45px rgba(124, 58, 237, 0.18), 0 12px 28px rgba(0, 0, 0, 0.24);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 140ms ease, box-shadow 140ms ease, filter 140ms ease;
        position: relative;
        outline: none;
    }

    .paimon-fab__main::after {
        content: "";
        position: absolute;
        inset: -7px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(255, 45, 85, 0.35), transparent 62%);
        opacity: 0.95;
        z-index: -1;
    }

    .paimon-fab__main:hover {
        filter: brightness(1.06);
    }

    .paimon-fab__main:active {
        transform: translateY(1px) scale(0.99);
        box-shadow: 0 14px 35px rgba(124, 58, 237, 0.16), 0 10px 22px rgba(0, 0, 0, 0.22);
    }

    .paimon-fab__panel {
        position: absolute;
        right: 6px;
        bottom: 74px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        opacity: 0;
        transform: translateY(10px) scale(0.96);
        transform-origin: 100% 100%;
        pointer-events: none;
        transition: opacity 170ms ease, transform 170ms ease;
    }

    .paimon-fab.is-open .paimon-fab__panel {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    .paimon-fab__item {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
        transition: transform 130ms ease, filter 130ms ease;
    }

    .paimon-fab__item:hover {
        transform: translateY(-2px) scale(1.05);
        filter: brightness(1.06);
        color: #fff;
        text-decoration: none;
    }

    .paimon-fab__icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .paimon-fab__item--zalo .paimon-fab__icon {
        background: linear-gradient(135deg, #0084ff, #00b3ff);
    }

    .paimon-fab__item--facebook .paimon-fab__icon {
        background: linear-gradient(135deg, #1877f2, #0d5ddf);
    }

    .paimon-fab__item--telegram .paimon-fab__icon {
        background: linear-gradient(135deg, #27a7e7, #1b92cf);
    }

    .paimon-fab__label {
        display: none;
    }

    @media (max-width: 480px) {
        .paimon-fab {
            right: 14px;
            bottom: 22px;
        }
    }
</style>

<div class="paimon-fab" id="paimonFab">
    <div class="paimon-fab__panel" role="menu" aria-label="Liên hệ nhanh">
        <?php if (!empty($zaloPhone)): ?>
            <a class="paimon-fab__item paimon-fab__item--zalo" href="https://zalo.me/<?=htmlspecialchars($zaloPhone);?>" target="_blank" rel="noopener" aria-label="Zalo">
                <div class="paimon-fab__icon"><i class="fas fa-phone-alt"></i></div>
                <div class="paimon-fab__label">Zalo</div>
            </a>
        <?php endif; ?>

        <?php if (!empty($facebookUrl)): ?>
            <a class="paimon-fab__item paimon-fab__item--facebook" href="<?=htmlspecialchars($facebookUrl);?>" target="_blank" rel="noopener" aria-label="Facebook">
                <div class="paimon-fab__icon"><i class="fab fa-facebook-f"></i></div>
                <div class="paimon-fab__label">Facebook</div>
            </a>
        <?php endif; ?>

        <?php if (!empty($telegramUrl)): ?>
            <a class="paimon-fab__item paimon-fab__item--telegram" href="<?=htmlspecialchars($telegramUrl);?>" target="_blank" rel="noopener" aria-label="Telegram">
                <div class="paimon-fab__icon"><i class="fab fa-telegram"></i></div>
                <div class="paimon-fab__label">Telegram</div>
            </a>
        <?php endif; ?>

    </div>

    <button class="paimon-fab__main" type="button" aria-label="Liên hệ" aria-expanded="false">
        <i class="fas fa-comments"></i>
    </button>
</div>

<script>
    (function () {
        var fab = document.getElementById("paimonFab");
        if (!fab) return;

        var btn = fab.querySelector(".paimon-fab__main");
        var panel = fab.querySelector(".paimon-fab__panel");

        function setOpen(isOpen) {
            if (isOpen) {
                fab.classList.add("is-open");
                btn.setAttribute("aria-expanded", "true");
            } else {
                fab.classList.remove("is-open");
                btn.setAttribute("aria-expanded", "false");
            }
        }

        btn.addEventListener("click", function (e) {
            e.preventDefault();
            setOpen(!fab.classList.contains("is-open"));
        });

        // Click outside to close
        document.addEventListener("click", function (e) {
            if (!fab.classList.contains("is-open")) return;
            if (fab.contains(e.target)) return;
            setOpen(false);
        });

        // ESC to close
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") setOpen(false);
        });
    })();
</script>

<?=$IULA->site('javascript_footer');?>
  <script>
        function openModal(modalId) {
            var modal = document.getElementById(modalId);
            modal.classList.remove('hidden');
        }

        function closeModal(modalId) {
            var modal = document.getElementById(modalId);
            modal.classList.add('hidden');
        }

        window.gtranslateSettings = {
            "default_language": "vi",
            "native_language_names": true,
            "globe_color": "#66aaff",
            "wrapper_selector": ".gtranslate_wrapper",
            "flag_size": 28,
            "alt_flags": {
                "en": "usa"
            },
            "globe_size": 24
        }
    </script>
    <script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>

<script type="text/javascript" src="<?=BASE_URL('public');?>/sweetalert2/sweetalert2.js"></script>
<script src="<?=BASE_URL('public/cute-alert');?>/cute-alert.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/bootstrap-flatpickr/bootstrap-flatpickr.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/bootstrap-flatpickr/bootstrap-flatpickr-vn.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/select2/js/select2.min.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/plugins/swiper/swiper-bundle.min.js"></script>
<script type="text/javascript" src="<?=BASE_URL('assets');?>/default/js/app.js"></script>
   <style>.intro-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .intro-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .intro-header h1 {
        font-size: 2.5em;
        color: #333;
        margin: 0;
    }
    @keyframes blink {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0;
        }
    }
    .intro-header p {
        font-size: 1.2em;
        color: #777;
        margin-top: 10px;
    }
    .intro-content {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }
    .intro-box {
        flex: 1 1 calc(33.333% - 20px);
        margin: 10px;
        padding: 20px;
        background-color: #f9fafc;
        border-radius: 8px;
        text-align: center;
        position: relative;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .intro-box::before, .intro-box::after {
        content: "";
        position: absolute;
        top: -5px;
        left: -5px;
        right: -5px;
        bottom: -5px;
        border: 3px solid transparent;
        border-image: linear-gradient(45deg, gold, deeppink) 1;
        border-radius: 8px;
        animation: clippath 3s linear infinite;
    }
    @keyframes clippath {
        0% {
            clip-path: polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%);
        }
        25% {
            clip-path: polygon(0% 0%, 100% 0%, 100% 0%, 0% 100%);
        }
        50% {
            clip-path: polygon(0% 0%, 100% 0%, 100% 100%, 100% 100%);
        }
        75% {
            clip-path: polygon(0% 0%, 0% 0%, 100% 100%, 0% 100%);
        }
        100% {
            clip-path: polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%);
        }
    }
    .intro-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }
    .intro-box h3 {
        font-size: 1.5em;
        color: #333;
        margin-bottom: 15px;
    }
    .intro-box p {
        font-size: 1em;
        color: #666;
    }
    @media (max-width: 768px) {
        .intro-content {
            flex-direction: column;
            align-items: stretch;
        }
        .intro-box {
            flex: 1 1 100%;
            margin: 10px 0;
        }
        .intro-header h1 {
            font-size: 2em;
        }
    }
</style>
</body>
</html>
