<?php
    require './required/header.php';
    require './required/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<body>
    <div class="container">
        <form action="save-student.php" method="post">
            <label for="stud_id">Student ID: </label>
            <input type="text" name="stud_id" id="stud_id" placeholder="e.g. 101" required>
            <br>
            
            <label for="name">Name: </label>
            <input type="text" name="name" id="name" placeholder="e.g. John Doe" required>
            <br>
            
            <label for="mobile">Mobile: </label>
            <input type="text" name="mobile" id="mobile" placeholder="e.g. 12345xxxxx" required>
            <br>
            
            <label for="email">Email: </label>
            <input type="email" name="email" id="email" placeholder="e.g. johndoe@gmail.com" required>
            <br>
            
            <label for="gender">Gender: </label>
            <input type="radio" name="gender" id="gender" value="Male" > Male 
            <input type="radio" name="gender" id="gender" value="Female"> Female 
            <br>
            <br>
            
            <label for="dob">Date Of Birth</label>
            <input type="date" name="dob" id="dob" required>
            <br>

            <label for="course">Courses:</label>
            <select name="course" id="course" required>
                <option value="HTML">HTML</option>
                <option value="CSS">CSS</option>                
                <option value="JS">JS</option>                
                <option value="BOOTSTRAP">BOOTSTRAP</option>
                <option value="PHP">PHP</option>
            </select>
            <br>

            <label for="city">City:</label>
            <input type="text" name="city" id="city" placeholder="e.g. Rajkot" required>
            <br>

            <label for="addr">Address:</label>
            <textarea name="addr" id="addr"></textarea>
            <br>

            <input type="submit" value="Save Student">

        </form>
    </div>
</body>
</html>