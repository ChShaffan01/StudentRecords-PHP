<?php require 'include/header.php';?> 
<div class='main-content'>
<h2>All Record</h2>
<table cellpadding="7px"> 

    <thead>
        
        <th>Id</th>
        <th>Name</th>
        <th>Address</th>
        <th>Class</th>
        <th>Phone</th>
        </thead>
    
   <tbody>
                
   <?php  require 'backend/logic.php';?>

   </tbody>
</table>
</div>

<?php require 'include/footer.php';?>