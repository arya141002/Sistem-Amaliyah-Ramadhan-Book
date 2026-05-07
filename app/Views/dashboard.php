<section id="about" class="about-area pt-110 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="about-title text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                    <h6 class="welcome">
                        <?php if (service('request')->getLocale() == 'en') : ?>
                            <h1>Marhaban Ya Ramadhan</h1>
                        <?php else : ?>
                            <h1>Marhaban Ya Ramadhan</h1>
                        <?php endif; ?>
                    </h6>
                    <h3 class="title">
                        <?php if (service('request')->getLocale() == 'en') : ?>
                            The Month Full of Mercy & Forgiveness
                        <?php else : ?>
                            Bulan Penuh Rahmat & Ampunan
                        <?php endif; ?>
                    </h3>
                </div>
            </div>
        </div> <!-- row -->
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-image mt-50 wow fadeInLeftBig" data-wow-duration="1s" data-wow-delay="0.5s">
                    <img src="<?= BASEURLKU; ?>oke.png" alt="">
                </div> <!-- about image -->
            </div>
            <div class="col-lg-6">
                <div class="about-content mt-50 wow fadeInRightBig" data-wow-duration="1s" data-wow-delay="0.5s">
                    <h3 class="title">
                        <?php if (service('request')->getLocale() == 'en'): ?>
                            Embrace the Blessings of Ramadan
                        <?php else: ?>
                            Menyambut Berkah Ramadhan
                        <?php endif; ?>
                    </h3>
                    <ul class="about-line">
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <?php
                        $hadist = [
                            'id' => 'قَالَ رَسُوْلُ اللهِ ﷺ: "مَنْ صَامَ رَمَضَانَ إِيمَانًا وَاحْتِسَابًا، غُفِرَ لَهُ مَا تَقَدَّمَ مِنْ ذَنْبِهِ" (رواه البخاري ومسلم)
                            <br><br>
                            Rasulullah ﷺ bersabda: "Barangsiapa berpuasa di bulan Ramadhan dengan iman dan mengharap pahala, maka akan diampuni dosa-dosanya yang telah lalu." (HR. Bukhari dan Muslim)',

                            'en' => 'قَالَ رَسُوْلُ اللهِ ﷺ: "مَنْ صَامَ رَمَضَانَ إِيمَانًا وَاحْتِسَابًا، غُفِرَ لَهُ مَا تَقَدَّمَ مِنْ ذَنْبِهِ" (رواه البخاري ومسلم)
                            <br><br>
                            The Prophet ﷺ said: "Whoever fasts during the month of Ramadan out of sincere faith and hoping for a reward, all his past sins will be forgiven." (Narrated by Bukhari & Muslim)'
                        ];
                    ?>
                    <p class="text"><?= $hadist[service('request')->getLocale()] ?? $hadist['id'] ?></p>

                </div> <!-- about content -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>
