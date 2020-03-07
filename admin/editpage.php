<?php 
 $id = $_GET['id'];
 $data = get_page_by_id($id);
?>
<div class="content-wrapper">
    <div class="row">
    <div class="col-md-10 grid-margin stretch-card">
        <div class="card">
        <div class="card-body">
            <h4 class="card-title">Edit PAGE</h4>
            <p class="card-description">
                Edit Page
            </p>
            <form class="forms-sample editpage-admin" method="post" action="<?php echo ROOT; ?>/editpage" onsubmit="return false;">
            <input type="hidden" value="<?php echo $id;?>" name='id'>
            <div class="form-group">
                <label for="Name">Name</label>
                <input type="text" class="form-control" name="pname" placeholder="Name" autocomplete="off" value="<?php echo $data['name']?>" required>
            </div>
            <div class="form-group">
                <label for="Slug">Slug</label>
                <input type="text" class="form-control" name='slug' placeholder="Slug" value="<?php echo $data['slug']?>" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id='content' name="content"><?php echo html_entity_decode($data['content']);?></textarea>
            </div>
            <button type="submit" class="btn btn-primary mr-2">Submit</button>
            </form>
        </div>
        </div>
    </div>

    </div>
</div>