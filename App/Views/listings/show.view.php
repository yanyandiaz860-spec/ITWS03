<?php
loadPartial('head');
loadPartial('navbar');
?>

<section class="container mx-auto max-w-4xl px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-6">
            <a href="/WS03/Public/listings" class="text-blue-500 hover:underline">
                <i class="fa fa-arrow-left"></i> Back to Listings
            </a>
        </div>

        <h1 class="text-3xl font-bold mb-4"><?= $listing->title ?></h1>
        
        <div class="mb-6">
            <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold mr-2">
                <?= $listing->tags ?>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <h3 class="font-semibold text-gray-700">Salary</h3>
                <p class="text-2xl font-bold text-green-600"><?= formatSalary($listing->salary) ?></p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700">Location</h3>
                <p class="text-lg"><?= $listing->city ?>, <?= $listing->state ?></p>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Job Description</h3>
            <p class="text-gray-600 leading-relaxed"><?= $listing->description ?></p>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Requirements</h3>
            <p class="text-gray-600 leading-relaxed"><?= $listing->requirements ?? 'No specific requirements listed.' ?></p>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Benefits</h3>
            <p class="text-gray-600 leading-relaxed"><?= $listing->benefits ?? 'Benefits to be discussed.' ?></p>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Contact Email</h3>
            <a href="mailto:<?= $listing->email ?>" class="text-blue-500 hover:underline">
                <?= $listing->email ?>
            </a>
        </div>

        <div class="mt-8">
            <a href="mailto:<?= $listing->email ?>" class="btn btn-primary">
                <i class="fa fa-paper-plane"></i>
                Apply Now
            </a>
        </div>
    </div>
</section>

<?php
loadPartial('footer');
?>
