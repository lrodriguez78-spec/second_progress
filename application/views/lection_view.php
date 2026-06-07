<!DOCTYPE html>
<html>
<head>
    <title>Election Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <a href="<?= site_url('elections') ?>" class="btn btn-secondary mb-3">
        ← Back
    </a>

    <div class="card">
        <div class="card-body">

            <h2><?= $election->title ?></h2>

            <p><?= $election->description ?></p>

            <hr>

            <p>
                <strong>Start:</strong>
                <?= date('M d, Y', strtotime($election->start_date)) ?>
            </p>

            <p>
                <strong>End:</strong>
                <?= date('M d, Y', strtotime($election->end_date)) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>