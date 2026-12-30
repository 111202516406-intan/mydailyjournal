<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
    <div id="demo"></div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
     document.getElementById("demo").innerHTML = "Hello, World!"; //javascript biasa
      $("#demo").html("Hello, World!"); //dengan jQuery
    </script>
  </body>
</html>
