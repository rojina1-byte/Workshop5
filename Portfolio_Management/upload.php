<?php
include "header.php";
include "functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        $message = "File uploaded successfully: " . $fileName;
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
?>

<h3>Upload Portfolio File</h3>

<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    Select file (PDF, JPG, PNG only):
    <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload">
</form>

<?php include "footer.php"; ?>
