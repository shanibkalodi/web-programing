
<?php
// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert book information
if (isset($_POST['submit'])) {

    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO book_details
            (book_no, title, edition, publisher)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt, "isss",
        $book_no, $title, $edition, $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Book details inserted successfully!</p>";
    } else {
        echo "<p>Error: " . htmlspecialchars(
            mysqli_stmt_error($stmt)
        ) . "</p>";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Information</title>
</head>

<body>

<h2 align="center">BOOK INFORMATION FORM</h2>

<form method="POST" action="">

    <table align="center" cellpadding="8">

        <tr>
            <td>Book Number:</td>
            <td>
                <input type="number" name="book_no" required>
            </td>
        </tr>

        <tr>
            <td>Title:</td>
            <td>
                <input type="text" name="title" required>
            </td>
        </tr>

        <tr>
            <td>Edition:</td>
            <td>
                <input type="text" name="edition" required>
            </td>
        </tr>

        <tr>
            <td>Publisher:</td>
            <td>
                <input type="text" name="publisher" required>
            </td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit"
                       value="Submit">
                <input type="reset" value="Clear">
            </td>
        </tr>

    </table>

</form>

<hr>

<h2 align="center">DISPLAY ALL BOOK DETAILS</h2>

<table border="1" align="center" cellpadding="10">

    <tr>
        <th>Book Number</th>
        <th>Title</th>
        <th>Edition</th>
        <th>Publisher</th>
    </tr>

<?php

// Retrieve all book records
$sql = "SELECT * FROM book_details ORDER BY book_no";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
        echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";

        echo "</tr>";
    }

} else {

    echo "<tr><td colspan='4'>No book records found</td></tr>";

}

mysqli_close($conn);

?>

</table>

</body>
</html>
