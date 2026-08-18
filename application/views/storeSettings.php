<!DOCTYPE html>
<html>

<head>
    <title>Store Settings</title>
</head>

<body>

<h1>Store Settings</h1>

<form action="<?php echo base_url('index.php/AdminController/updateStoreName'); ?>" method="post">

    <label>Store Name:</label>

    <input 
        type="text" 
        name="store_name"
        value="<?php echo $admin->store_name; ?>"
        required
    >

    <br><br>

    <button type="submit">
        Save Store Name
    </button>

</form>

<br>

<a href="<?php echo base_url('index.php/AdminController/adminPage'); ?>">
    Back to Dashboard
</a>

</body>

</html>