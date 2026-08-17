<!DOCTYPE html>
<html>

<head>
    <title>Manage Reservations</title>
</head>

<body>

<h1>Manage Reservations</h1>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>User Email</th>
    <th>Food</th>
    <th>Quantity</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>


<?php foreach($reservations as $row){ ?>

<tr>

<td>
    <?php echo $row->id; ?>
</td>

<td>
    <?php echo $row->email; ?>
</td>

<td>
    <?php echo $row->food_name; ?>
</td>

<td>
    <?php echo $row->quantity; ?>
</td>

<td>
    <?php echo $row->reservation_time; ?>
</td>


<td>
    <?php echo $row->status; ?>
</td>


<td>

<?php if($row->status == "Pending"){ ?>

    <a href="<?php echo base_url('index.php/AdminController/updateStatus/'.$row->id.'/Approved'); ?>">
        Approve
    </a>

    &nbsp;

    <a href="<?php echo base_url('index.php/AdminController/updateStatus/'.$row->id.'/Rejected'); ?>">
        Reject
    </a>


<?php } elseif($row->status == "Approved"){ ?>

    <a href="<?php echo base_url('index.php/AdminController/updateStatus/'.$row->id.'/Completed'); ?>">
        Complete
    </a>


<?php } elseif($row->status == "Rejected"){ ?>

    Rejected


<?php } elseif($row->status == "Completed"){ ?>

    Completed


<?php } else { ?>

    No Action

<?php } ?>

</td>


<?php } ?>

</table>

<br>

<a href="<?php echo base_url('index.php/AdminController/adminPage'); ?>">
    Back to Dashboard
</a>

</body>

</html>