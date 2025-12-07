<?php include("common/header.php") ?>

<div class="row">
 <div class="col-md-3">

  <div class="card border-0 shadow border-end border-start border-warning user-form mt-4">

   <form>

    <div class="input-grp p-3">
     <label for="user_name">User Name:</label>
     <input type="text" placeholder="User name..." class="form-control" name="user-name" id="user_name">
    </div>

    <div class="input-grp p-3">
     <label for="user_email">User email:</label>
     <input type="email" placeholder="User email..." class="form-control" name="user-email" id="user_email">
    </div>

    <div class="input-grp p-3">
     <label for="user_phone">User Phone:</label>
     <input type="number" placeholder="User phone..." class="form-control" name="user-phone" id="user_phone">
    </div>


    <div class="input-grp input-group p-3">

     <select name="user-gender" class="form-select" id="user_gender">
      <option value="">Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
      <option value="Custom">Custom</option>
     </select>

     <select name="user-status" class="form-select" id="user_status">
      <option value="">Status</option>
      <option value="1">Active</option>
      <option value="0">Disabled</option>
     </select>
    </div>



    <div class="input-grp input-group p-3">

     <select name="user-role" class="form-select" id="user_role">
      <option value="Role">Role</option>
      <option value="Admin">Admin</option>
      <option value="user">user</option>
     </select>

    </div>


   </form>

  </div>

 </div>
 <div class="col-md-8 mt-4">
  <table class="table table-bordered ">
   <thead  class="text-center">
    <tr>
     <th>user_id</th>
     <th>Name</th>
     <th>Phone</th>
     <th>Role</th>
     <th>Status</th>
     <th>Thumbnail</th>
     <th>Action</th>
    </tr>

   </thead>
   <tbody class="text-center ">
    <tr class="">
     <td class="text-muted" >1</td>
     <td class="text-muted" >Safiullah</td>
     <td class="text-muted" >078993728</td>
     <td class="text-muted" >Admin</td>
     <td class="text-muted"  class=" text-success">Active</td>
     <td class="text-muted" >profile.png</td>
     <td class="text-muted" >

     <button class="btn btn-sm btn-danger">Del</button>
     <button class="btn btn-sm btn-warning">Edit</button>

     </td>
    </tr>
   </tbody>
  </table>

 </div>
</div>


<?php include("common/footer.php") ?>