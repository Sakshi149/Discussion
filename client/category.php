<?php
include("./common/db.php");

$query = "SELECT * FROM category";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
?>
    <option value="<?php echo $row['Id']; ?>">
        <?php echo ucfirst($row['name']); ?>
    </option>
<?php
}
?>