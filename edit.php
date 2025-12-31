<?php
include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $course, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    
    <a href="index.php">← Back to List</a>
    <br><br>
    
    <form method="POST" action="">
        <table>
            <tr>
                <td><label>Name:</label></td>
                <td><input type="text" name="name" value="<?php echo $student['name']; ?>" required></td>
            </tr>
            <tr>
                <td><label>Email:</label></td>
                <td><input type="email" name="email" value="<?php echo $student['email']; ?>" required></td>
            </tr>
            <tr>
                <td><label>Course:</label></td>
                <td><input type="text" name="course" value="<?php echo $student['course']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><br>
                    <input type="submit" value="Update Student">
                    <a href="index.php" style="margin-left:20px">Cancel</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>