<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href=https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css rel="stylesheet">

</head>
<body>
    <div class="container mt-3">
    <h3>Tooltip Positioning</h3>
    <p>The data-bs-placement attribute specifies the tooltip position.</p>
    <a href="#"data-bs-toggle="tooltip"data-bs-placement="top"title="Hooray!">Top</a>
    <a href="#"data-bs-toggle="tooltip"data-bs-placement="bottom"title="Hooray!">Bottom</a>
    <a href="#" data-bs-toggle="tooltip"data-bs-placement="left"title="Hooray!">left</a>
    <a href="#" data-bs-toggle="tooltip"data-bs-placement="right"title="Hooray!">right</a>
</div>
<script>
    var tooltipTriggerList=[].slice.call(document.querySelectorAll('[data-bs-toogle="tooltip"]'))
    var tooltiplist=tooltipTriggerlist.map(function(tooltipTriggerEl){
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
</body>
</html>