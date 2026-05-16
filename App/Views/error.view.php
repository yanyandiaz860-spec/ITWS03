<?php
loadPartial('head');
loadPartial('navbar');
?>

<div class="error-page">
    <div class="error-wrap">
        <div class="error-card">
            <div class="error-badge-simple"><?= $status ?> Error</div>

            <h1 class="error-title-simple"><?= $message ?></h1>

            <p style="text-align: center; margin: 1rem 0;">
                <a href="/WS03/Public/listings" style="color: #0f766e; text-decoration: underline;">
                    Go back to listings
                </a>
            </p>

            <div class="error-actions">
                <a href="/WS03/Public/" class="btn btn-primary">
                    <i class="fa fa-home"></i>
                    Go Back Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php
loadPartial('footer');
?>
