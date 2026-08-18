<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>

<body>

    <h1>Admin Dashboard</h1>
    <h2><?php echo $admin->store_name; ?></h2>
    <p>Welcome to the Food Reservation System.</p>


    <h3>Admin Menu</h3>

    <a href="<?php echo base_url('index.php/FoodController/index'); ?>">
        Manage Food
    </a>

    <br><br>

    <a href="<?php echo base_url('index.php/AdminController/reservations'); ?>">
        Manage Reservations
    </a>

    <br><br>

    <a href="<?php echo base_url('index.php/AdminController/logout'); ?>">
        Logout
    </a>
<br><br>
    <a href="<?php echo base_url('index.php/AdminController/storeSettings'); ?>">
    Store Settings
</a>

</body>
</html>