<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Belépés</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="2.egyesitettcss.css">


</head>

<body>
  <div class="include">
    <?php
    include("2.menu.php");
    ?>
  </div>

  <form action="2.belepes_feldolg.php" method="post" class="container md-5" style="max-width: 35rem; margin-top:1rem">

    <?php
    if (isset($_SESSION["Err"])) {
      print "<div class='alert alert-danger p-0'><ul class='mb-0'>";
      foreach ($_SESSION["Err"] as $error) {
        print "<li>$error</li>";
      }
      print "</ul></div>";
      unset($_SESSION["Err"]);
    }
    ?>


    <h2 class="text-center">Belépési adatok</h2>

    <div class="mb-3">
      <label for="exampleFormControlInput1" class="form-label">Add meg az email címed</label>
      <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com"
        value="<?php print ($_SESSION["Adatok"]["email"]) ?? "" ?>">
    </div>

    <div class="mb-3">
      <label for="exampleFormControlInput1" class="form-label">Add meg a jelszavad</label>
      <input type="password" name="password" class="form-control" id="exampleFormControlInput1">
    </div>

    <button type="submit" class="btn btn-primary mx-auto d-block">Belépés</button>

  </form>

  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>

<?php unset($_SESSION["Adatok"]);
