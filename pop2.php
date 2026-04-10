<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bootstrap Popover Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

<div class="container mt-5">
    <h3>Top & Bottom</h3>

    <a href="#" class="btn btn-primary" data-bs-toggle="popover" data-bs-placement="top" title="Header" data-bs-content="Content">Top</a>

    <a href="#" class="btn btn-success" data-bs-toggle="popover" data-bs-placement="bottom" title="Header" data-bs-content="Content">Bottom</a>
</div>

<div class="container mt-5">
    <h3>Left & Right</h3>

    <a href="#" class="btn btn-warning" data-bs-toggle="popover" data-bs-placement="left" title="Header" data-bs-content="Content">Left</a>

    <a href="#" class="btn btn-danger" data-bs-toggle="popover" data-bs-placement="right" title="Header" data-bs-content="Content">Right</a>
</div>

<script>
var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
popoverTriggerList.map(function (el) {
    return new bootstrap.Popover(el)
})
</script>

</body>
</html>