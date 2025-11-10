<!DOCTYPE html>
<html>
<head>
    <title>Excel Import - Location Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <div class="card shadow p-4">
        <h4 class="mb-4">📥 Import Locations (Country → State → City)</h4>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error'); ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
        <?php endif; ?>

        <form action="/import/upload" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="excel_file" class="form-label">Select Excel File (.xlsx)</label>
                <input type="file" class="form-control" name="excel_file" id="excel_file" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload & Import</button>
        </form>

        <hr>

        <p class="text-muted mt-3">
            <b>Excel Format:</b><br>
            Country | Country Code | State | State Code | City | Population | Active (Yes/No)
        </p>

        <a href="/cities" class="btn btn-outline-primary btn-sm">← Back to Cities</a>
        <a href="/import/sample" class="btn btn-outline-secondary btn-sm">📥 Download Sample File</a>
    </div>
</div>

</body>
</html>
