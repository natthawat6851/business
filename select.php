<?php
require "connect.php";

$sql = "SELECT * FROM customer,country WHERE customer.CountryCode = country.CountryCode ";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($result);
?>

<html>

<head>
    <title>Select to See Detail 651</title>
</head>

<body>

    <?php
    require "connect.php";

    $sql = "SELECT * FROM customer,country WHERE customer.CountryCode = country.CountryCode ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    ?>

    <table width="800" border="1">

        <tr>
            <th width="90">
                <div align="center">รหัสผู้ใช้</div>
            </th>

            <th width="140">
                <div align="center">ชื่อ</div>
            </th>

            <th width="120">
                <div align="center">วันเกิด</div>
            </th>

            <th width="100">
                <div align="center">อีเมล์</div>
            </th>

            <th width="50">
                <div align="center">ประเทศ</div>
            </th>

            <th width="70">
                <div align="center">ยอดหนี้</div>
            </th>

            <th width="70">
                <div align="center">ชื่่อประเทศ</div>
            </th>

        </tr>

        <?php
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>

            <tr>

                <td>
                    <?php echo $result["CustomerID"]; ?>
                </td>

                <td>
                    <?php echo $result["Name"]; ?>
                </td>

                <td>
                    <?php echo $result["Birthdate"]; ?>
                </td>

                <td>
                    <?php echo $result["Email"]; ?>
                </td>

                <td>
                    <?php echo $result["CountryCode"]; ?>
                </td>

                <td>
                    <?php echo $result["OutstandingDebt"]; ?>
                </td>

                <td>
                    <?php echo $result["CountryName"]; ?>
                </td>

            </tr>

        <?php
        }
        ?>

    </table>

    <?php
    $conn = null;
    ?>

</body>

</html>