<div class="py-5" 
     style="background-image: url('<?= BASEURLKU ?>bg01.png');
        background-size: cover;
        background-position: center;
        width: 100%;
        min-height: 800px;">
    <div class="container mt-5">
        <h2 class="text-center mb-4 text-white">
            <?= (service('request')->getLocale() == 'en') ? 'Campus' : 'Kampus'; ?>
        </h2>
        <div class="row justify-content-center">
            <?php foreach ($branch as $b): ?>
                <div class="col-md-4 mb-4">
                    <a href="<?= BASEURLKU;?>ramadhan-activity/<?= $b['id'] ?>" class="card-link" style="text-decoration:none;">
                        <div class="card shadow h-100 animated-card">
                            <?php if (!empty($b['image'])): ?>
                                <img src="<?= BASEURLKU .'/branch/'. $b['image']?>" class="card-img-top" alt="<?= htmlspecialchars($b['nama_branch']) ?>" style="height:180px;object-fit:cover;">
                            <?php else: ?>
                                <img src="<?= BASEURLKU ?>assets/img/default_branch.jpg" class="card-img-top" alt="Default Image" style="height:180px;object-fit:cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($b['nama_branch']) ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    // Optional: Add ripple effect on click
    document.querySelectorAll('.card-link').forEach(function(card) {
        card.addEventListener('click', function(e) {
            var ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.left = e.offsetX + 'px';
            ripple.style.top = e.offsetY + 'px';
            this.querySelector('.animated-card').appendChild(ripple);
            setTimeout(function() {
                ripple.remove();
            }, 600);
        });
    });
</script>