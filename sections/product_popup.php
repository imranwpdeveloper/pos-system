<div class="modal fade" id="editModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form method="POST" action="products.php">

<div class="modal-header">
<h5>Edit Product</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-3">

<input type="hidden" name="edit_id" id="edit_id">

<!-- NAME -->
<div class="col-md-6">
<label class="form-label">Product Name *</label>
<input type="text" name="edit_name" id="edit_name" 
class="form-control" required>
</div>

<!-- BARCODE -->
<div class="col-md-6">
<label class="form-label">Barcode *</label>
<input type="text" name="edit_barcode" id="edit_barcode" 
class="form-control" required>
</div>

<!-- CATEGORY -->
<div class="col-md-6">
<label class="form-label">Category *</label>
<select name="edit_category" id="edit_category" 
class="form-select" required>
<option value="">Select Category</option>
<?php
$res=$imwp_conn->query("SELECT * FROM imwp_categories");
while($r=$res->fetch_assoc())
echo "<option value='{$r['id']}'>{$r['name']}</option>";
?>
</select>
</div>

<!-- SUBCATEGORY -->
<div class="col-md-6">
<label class="form-label">Subcategory</label>
<select name="edit_subcategory" id="edit_subcategory" 
class="form-select">
<option value="">Select Subcategory</option>
<?php
$res=$imwp_conn->query("SELECT * FROM imwp_subcategories");
while($r=$res->fetch_assoc())
echo "<option value='{$r['id']}'>{$r['name']}</option>";
?>
</select>
</div>

<!-- BRAND -->
<div class="col-md-6">
<label class="form-label">Brand</label>
<select name="edit_brand" id="edit_brand" 
class="form-select">
<option value="">Select Brand</option>
<?php
$res=$imwp_conn->query("SELECT * FROM imwp_brands");
while($r=$res->fetch_assoc())
echo "<option value='{$r['id']}'>{$r['name']}</option>";
?>
</select>
</div>

<!-- OPTIONAL FIELDS -->
<div class="col-md-4">
<label class="form-label">Stock</label>
<input type="number" step="0.01" 
name="edit_stock" id="edit_stock" class="form-control">
</div>

<div class="col-md-4">
<label class="form-label">Purchase Price</label>
<input type="number" step="0.01" 
name="edit_purchase_price" id="edit_purchase_price" class="form-control">
</div>

<div class="col-md-4">
<label class="form-label">Sale Price</label>
<input type="number" step="0.01" 
name="edit_sale_price" id="edit_sale_price" class="form-control">
</div>

<div class="col-md-6">
<label class="form-label">Alert Level</label>
<input type="number" step="0.01" 
name="edit_alert_level" id="edit_alert_level" class="form-control">
</div>

<div class="col-md-6">
<label class="form-label">Status</label>
<select name="edit_status" id="edit_status" 
class="form-select">
<option value="active">Active</option>
<option value="inactive">Inactive</option>
</select>
</div>

</div>

<div class="modal-footer">
<button type="submit" name="update_product" 
class="btn btn-primary">
Update Product
</button>
</div>

</form>

</div>
</div>
</div>
<script>
document.querySelectorAll(".editBtn").forEach(btn=>{
    btn.addEventListener("click",function(){
        document.getElementById("edit_id").value=this.dataset.id;
        document.getElementById("edit_name").value=this.dataset.name;
        document.getElementById("edit_barcode").value=this.dataset.barcode;
        document.getElementById("edit_stock").value=this.dataset.stock;
        document.getElementById("edit_sale_price").value=this.dataset.sale;
        document.getElementById("edit_status").value=this.dataset.status;
    });
});
</script>
