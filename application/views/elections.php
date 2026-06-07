<!DOCTYPE html>
<html>
<head>
    <title>Elections</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">All Elections</h2>

    <?php foreach($elections as $e): ?>

        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <h4><?= $e->title ?></h4>

                <p><?= $e->description ?></p>

                <small>
                    <?= date('M d, Y', strtotime($e->start_date)) ?>
                    -
                    <?= date('M d, Y', strtotime($e->end_date)) ?>
                </small>

                <br><br>

                <a href="<?= site_url('elections/view/'.$e->id) ?>"
                   class="btn btn-primary btn-sm">
                   View Details
                </a>

            </div>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>