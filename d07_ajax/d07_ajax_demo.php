<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajx-demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Ajax Demo </h2>
        <hr />

        <div class="col-md-4">
        <div>
            <label for="inputNumber">input number: </label>
            <input type="number" id="n1" name="so1" class="form-control" value="100">
        </div>

        <div>
            <label for="inputNumber">input number: </label>
            <input type="number" id="n2" name="so2" class="form-control" value="300">
        </div>
        <br/>
        <button id="btnOK" name="btnADD" class="btn btn-primary">Add</button>

        <div id="result"></div>
        </div>

    </div>
</body>

</html>
<script>
// lap trinh DOM - Document Object Model
// document.getElementById("btnOK").addEventListener("click", function() {
//     var n1 = document.getElementById("n1").value;
//     var n2 = document.getElementById("n2").value;
//     var result = parseInt(n1) + parseInt(n2);
//     document.getElementById("result").innerHTML = "Result: " + result;
// });

// lap trinh AJAX - Asynchronous JavaScript and XML
document.getElementById("btnOK").addEventListener("click", function() {
    var n1 = document.getElementById("n1").value;
    var n2 = document.getElementById("n2").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "d07_ajax_demo_add.php?n1=" + n1 + "&n2=" + n2, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("result").innerHTML = xhr.responseText;
        }
    };  
    xhr.send();
});
</script>