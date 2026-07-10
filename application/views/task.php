<!DOCTYPE html>

<html>
<head>
    <title>Interview Task</title>


<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css" />

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

<style>
    .container {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }

    .form-section {
        width: 30%;
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 5px;
    }

    .table-section {
        width: 70%;
    }

    input, textarea, select {
        width: 100%;
        padding: 6px;
    }

    button {
        padding: 8px 12px;
        margin-right: 5px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            flex-direction: column;
        }
        .form-section, .table-section {
            width: 100%;
        }
    }
</style>


</head>

<body>
<h3>Interview Task</h3>
<div class="container">




<!-- FORM -->
<div class="form-section">
    <h2>Task Form</h2>

    <form action="#" method="post" id="inputForm">

        <label>Title *</label><br>
        <input type="text" name="name" required placeholder="Title"><br><br>

        <label>Description *</label><br>
        <textarea name="description" id="description" required placeholder="Description"></textarea><br><br>

        <label>Status *</label><br>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select><br><br>

        <button type="button" id="saveBtn">Submit</button>
        <button type="reset" id="reset">Reset</button>

    </form>
</div>

<!-- TABLE -->
<div class="table-section">
    <h2>Task List</h2>

    <table id="myTable" class="display">
        <thead>
            <tr>
                <th>Id</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(!empty($tasks)){
                foreach($tasks as $row){ ?>
                    <tr>
                        <td><?=$row['id']?></td>
                        <td><?=$row['name']?></td>
                        <td><?=$row['description']?></td>
                        <td><?=$row['status']?></td>
                        <td>
                            <a href="<?=base_url('welcome/edit_task/'.base64_encode($row['id']));?>">
                                Edit
                            </a>
                        </td>
                        <td>
                            <a href="<?=base_url('welcome/delete_task/'.$row['id']);?>" 
                               onclick="return confirm('Are you sure want to delete the task ?')">
                               Delete
                            </a>
                        </td>
                    </tr>
            <?php } } ?>
        </tbody>
    </table>
</div>


</div>

<script>
$(document).ready(function(){

    // Save Task
    $('#saveBtn').on('click', function(){

        const form = $('#inputForm')[0];
        const formData = new FormData(form);

        $.ajax({
            url: '<?=base_url('welcome/insert_task')?>',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
                const res = JSON.parse(response);

                if(res.success){
                    alert(res.message);
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });

    });

    $('#reset').on('click', function(){
        $('#inputform')[0].reset();
    });

    // DataTable Init
    $('#myTable').DataTable();

});
</script>

</body>
</html>
