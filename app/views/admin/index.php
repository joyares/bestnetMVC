<h2>Admin Panel - Customer Leads</h2>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr style="background: #f4f4f4;">
            <th>Phone</th>
            <th>Address</th>
            <th>Submitted At</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data['leads'] as $lead) : ?>
            <tr>
                <td><?= $lead->phone ?></td>
                <td><?= $lead->address ?></td>
                <td><?= $lead->created_at ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>