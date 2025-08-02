<!DOCTYPE html>
<html>

<head>
     <title>Form fillup</title> 
     <link rel="stylesheet" type="text/css" href="style1.css">
     
</head>

<body>
     <form action="formfill_check.php" method="post" enctype="multipart/form-data">
          <h2>Form fillup For Diabetes</h2>
          <?php if (isset($_GET['error'])) { ?>
               <p class="error"><?php echo $_GET['error']; ?></p>
          <?php } ?>
          <?php if (isset($_GET['success'])) { ?>
               <p class="success"><?php echo $_GET['success']; ?></p>
          <?php } ?>
          <label>age</label>         
          <input type="number" name="age" id="age" placeholder="age">

          <label>Glucose</label>
          <input type="number" name="glucose" id="glucose" placeholder="glucose">

          <label>Insulin</label>         
          <input type="number" name="insulin" id="insulin" placeholder="insulin">

          <label>BMI</label>         
          <input type="number" name="BMI" id="BMI" placeholder="BMI">

          <label>blood_pressure</label>         
          <input type="number" name="blood_pressure" id="blood_pressure" placeholder="blood_pressure">

          <label>pregnancy</label>         
          <input type="number" name="pregnancy" id="pregnancy" placeholder="pregnancy">

          <label>skin_thickness</label>         
          <input type="number" name="skin_thickness" id="skin_thickness" placeholder="skin_thickness">       

          <label>DiabetesPedigreeFunction</label>
          <input type="number" name="DPF" placeholder="DPF" id="DPF">

          <button type="submit" name="submit" id="submit">submit</button>
     </form>
</body>

</html>