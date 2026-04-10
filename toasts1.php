<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap example toast</title>
    <link href=https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css rel="stylesheet">


</head>
<body>
    <div class="container mt-3">
    <h3>Toast Example</h3>
    <p>in this example,we use a button to show the toast message.</p>
    <button type="button"class="btn btn-primary"id="toastbtn">show toast</button>
    <div class="toast">
    <div class="toast-header">
    <strong class="me-auto">toast header</strong>
    <button type="button" class="btn-close"data-bs-dismiss="toast"></button>
</div>
<div class="toast-body">
<p>some text inside the toast body</p>
</div>
</div>
</div>
<script>
    document.getElementById("toastbtn").onclick=function(){
        var toastElist=[].slice.call(document.querySelectorAll('.toast'))
        var toastList=toastElist.map(function(toastEl){
    })
    toastList.forEach(toast=>toast.show())
}
    </script>
    
</body>
</html>