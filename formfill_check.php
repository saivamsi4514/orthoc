<?php 
include "database_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
	if (isset($_POST["submit"])) {

		function validate($data){
			$data = trim($data);
			$data = stripslashes($data);
			$data = htmlspecialchars($data);
			return $data;
		}

		$age = validate($_POST['age']);
        $glucose = validate($_POST['glucose']);
        $insulin = validate($_POST['insulin']);
        $BMI =validate($_POST['BMI']);
        $blood_pressure = validate($_POST['blood_pressure']);
        $pregnancy = validate($_POST['pregnancy']);
        $skin_thickness = validate($_POST['skin_thickness']);
        $DPF = validate($_POST['DPF']);
        
		if (empty($age)) {
            header("Location: formfill.php?error=age is required");
            exit();
        } else if (empty($glucose)) {
            header("Location: formfill.php?error=glucose is required");
            exit();
        } else if (empty($insulin)) {
            header("Location: formfill.php?error=insulin is required");
            exit();
        }else if (empty($BMI)) {
            header("Location: formfill.php?error=BMI is required");
            exit();
        } else if (empty($blood_pressure)) {
            header("Location: formfill.php?error=blood_pressure is required");
            exit();
        } else if (empty($pregnancy)) {
            header("Location: formfill.php?error=pregnancy is required");
            exit();
       } else if (empty($skin_thickness)) {
            header("Location: formfill.php?error=skin_thickness is required");
            exit();
       }  else if (empty($DPF)) {
            header("Location: formfill.php?error=DPF is required");
            exit();
       }

		 else {
			
            $stmt = $conn->prepare("INSERT INTO parameters_table(age,glucose,insulin,BMI,blood_pressure,pregnancy,skin_thickness,DPF) VALUES(?,?,?,?,?,?,?,?)");
            $stmt->bind_param("iiiiiiii", $age, $glucose, $insulin, $BMI, $blood_pressure, $pregnancy, $skin_thickness,$DPF);
            if ($stmt->execute()) {
                header("Location: formfill.php?success=successfully inserted");
                exit();
            } else {
                header("Location: formfill.php?error=Failed to insert data");
                exit();
            }

			}
		}
	}	
else{
	header("Location: formfill.php");
	exit();
}