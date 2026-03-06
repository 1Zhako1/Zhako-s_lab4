//Using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    
    
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $dob = trim($_POST['dob']);
    $departmentCode = trim($_POST['department']);
    
   
    if (empty($firstName) || empty($lastName) || empty($dob) || empty($departmentCode)) 
    {
        echo "<h2 style='color: red; text-align: center;'>Validation Error: All fields are required.</h2>";
        
        exit;
    }

    
    
    //Take the first 4 letters of the first name
    $fn_part = substr($firstName, 0, 4);
    
    //Take the first 4 letters of the last name
    $ln_part = substr($lastName, 0, 4);
    
    
    $year_part = date("y"); 
    $base_email = strtolower($fn_part . $ln_part . $year_part);
    $final_email = $departmentCode . "_" . $base_email . "@jbu.edu";

    echo "<!DOCTYPE html>";
    echo "<html lang='en'>";
    echo "<head><title>Generated Email</title>";
    echo "<style>";
    echo "body { font-family: Arial, sans-serif; text-align: center; background-color: #f4f4f9; padding: 50px; }";
    echo ".card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: inline-block; }";
    echo ".email-display { font-size: 22px; color: #0056b3; font-weight: bold; background: #e9ecef; padding: 15px; border-radius: 4px; }";
    echo "</style>";
    echo "</head><body>";
    echo "<div class='card'>";
    echo "<h2>Admission Successful</h2>";
    echo "<p>Welcome, " . htmlspecialchars($firstName) . " " . htmlspecialchars($lastName) . "!</p>";
    echo "<h3>Your Official Student Email ID:</h3>";
    echo "<div class='email-display'>" . htmlspecialchars($final_email) . "</div>";
    echo "</div>";
    echo "</body></html>";

} 

else 
{
    
    echo "Error: Please submit the form to access this page.";
}
?>