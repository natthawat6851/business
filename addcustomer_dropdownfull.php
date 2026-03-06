<?php
require 'connect.php';

$sql_select = "SELECT * FROM country ORDER BY CountryCode";
$stmt_s = $conn->prepare($sql_select);
$stmt_s->execute();
?>

<html>
<title>User Registration</title>

<body>

    <h1>Add Customer but not in order of column</h1>

    <form action="" method="POST">

        <input type="text" placeholder="Enter Customer ID" name="CustomerID">
        <br><br>

        <input type="text" placeholder="Enter Name" name="Name">
        <br><br>

        <input type="number" placeholder="Enter OutstandingDebt" name="OutstandingDebt">
        <br><br>

        <input type="email" placeholder="Enter Email" name="Email">
        <br><br>

        <input type="date" name="Birthdate">
        <br><br>

        <label>Select a country code</label>

        <select name="CountryCode">

            <?php
            while ($cc = $stmt_s->fetch(PDO::FETCH_ASSOC)) {
            ?>

                <option value="<?php echo $cc["CountryCode"]; ?>">
                    <?php echo $cc["CountryName"]; ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <input type="submit" value="Submit" name="submit">

    </form>

</body>

</html>

<?php

if (isset($_POST['submit'])) {

    $sql = "INSERT INTO customer
    (CustomerID,Name,CountryCode,OutstandingDebt,Email,Birthdate)
    VALUES
    (:CustomerID,:Name,:CountryCode,:OutstandingDebt,:Email,:Birthdate)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':CustomerID', $_POST['CustomerID']);
    $stmt->bindParam(':Name', $_POST['Name']);
    $stmt->bindParam(':CountryCode', $_POST['CountryCode']);
    $stmt->bindParam(':OutstandingDebt', $_POST['OutstandingDebt']);
    $stmt->bindParam(':Email', $_POST['Email']);
    $stmt->bindParam(':Birthdate', $_POST['Birthdate']);

    $result = $stmt->execute();

    if ($result) {
        echo "Successfully added new customer";
    } else {
        echo "Fail to add new customer";
    }
}
?>