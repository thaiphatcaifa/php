<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajax-search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container">
        <h2>Ajax Search </h2>
        <h3>Search Module by Name</h3>
        <hr />

        <div>
            <label for="inputSearch">input module name : </label>
            <input type="text" id="sName" name="sName" class="form-control"
                placeholder="Enter search term... ">
        </div>

        <br />
        <button id="btnSearch" name="btnSearch" class="btn btn-primary">Search</button>
        <br />

        <!-- Search Result display here -->
        <div id="searchResult"></div>

    </div>

    <script>
        document.getElementById("btnSearch").addEventListener("click", function() {
            var searchTerm = document.getElementById("sName").value;

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "d07_ajax_search_process.php?searchTerm=" + encodeURIComponent(searchTerm), true);
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("searchResult").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        });
    </script>
</body>

</html>