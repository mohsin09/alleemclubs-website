<?php
include('authentication.php');
include('includes/header.php');
include('includes/topbar.php');
include('includes/sidebar.php');

?>

<div class = "content-wrapper">
<section class = "content mt-4">
    <div class = "container">
        <div class = "row">
            <div class = "col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Gift Category
                        
                       
                        </h4>
                    </div>
                    
                    <div class = "card-body">
                        <button href="#" type="button" data-toggle="modal" data-target="#categoryModal" class = "btn btn-primary float-right">Add</button>

                    </div>
                  
                </div>

            </div>

        </div>

    </div>

</section>
</div>




<?php include('includes/script.php'); ?>
<?php include('includes/footer.php'); ?>