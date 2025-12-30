<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to <?= $setting['name'] ?></h1>
        <p>Your trusted investment platform</p>
        <a href="<?= BASE_URL ?>/register" class="btn btn-primary">Get Started</a>
    </div>
</section>

<!-- Plans Section -->
<section class="plans">
    <div class="container">
        <h2>Our Investment Plans</h2>
        <div class="row">
            <?php foreach ($plans as $plan): ?>
                <div class="col-md-4">
                    <div class="plan-card">
                        <h3><?= $plan['name'] ?></h3>
                        <p class="price"><?= format_money($plan['min_amount']) ?> - <?= format_money($plan['max_amount']) ?></p>
                        <p class="roi"><?= $plan['roi'] ?>% ROI</p>
                        <a href="<?= BASE_URL ?>/register" class="btn btn-success">Invest Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>