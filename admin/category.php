<?php
include('authentication.php');
include('includes/header.php');
include('includes/topbar.php');
include('includes/sidebar.php');

?>
<!-- Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Gift Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="code.php" method = "POST">
            <div class="modal-body">
              <div class="form-group">
                <label for="">Category Name</label>
                <input type="text" name= "name" class="form-control" required>
              </div>
              <div class="form-group">
                <label for="">Description</label>
                <textarea name=""  name= "description" class="form-control" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label for="">Trending</label>
                <input type="checkbox" name= "trending" >Trending
              </div>
              <div class="form-group">
                <label for="">Status</label>
                <input type="checkbox" name= "status" >Status
              </div>
            </div>
        
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name = "category_save" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>

<div class = "content-wrapper">
<section class = "content mt-4">
    <div class = "container">
        <div class = "row">
            <div class = "col-md-12">
              <?php  include ('message.php');?>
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