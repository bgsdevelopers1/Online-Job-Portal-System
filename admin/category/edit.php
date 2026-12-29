<?php
require_admin();
$categoryid = (int)($_GET['id'] ?? 0);
$category = new Category();
$singlecategory = $category->single_category($categoryid);
if (!$singlecategory) {
    echo '<div class="alert alert-warning">Category not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <fieldset>
    <legend>Update Category</legend>
    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="CATEGORY">Category:</label>
        <div class="col-md-8">
          <input id="CATEGORYID" name="CATEGORYID" type="hidden" value="<?php echo (int)$singlecategory->CATEGORYID; ?>">
          <input class="form-control input-sm" id="CATEGORY" name="CATEGORY" placeholder="Category" type="text" value="<?php echo e($singlecategory->CATEGORY); ?>" required>
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
        <div class="col-md-offset-4 col-md-8">
          <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
          <a href="index.php" class="btn btn-default btn-sm">Cancel</a>
        </div>
      </div>
    </div>
  </fieldset>
</form>
