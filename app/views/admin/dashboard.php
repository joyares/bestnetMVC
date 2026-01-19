<h2>Admin Panel</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Date</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
