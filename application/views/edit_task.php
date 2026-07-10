<html>
<head>
    <title>Interview Task</title>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css" />
  
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

</head>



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


<body>

<h1>Edit Task</h1> 

<div class="form-section">
    <form action="#" method = "post" id="inputForm">

    <lable>Title *<label><br>
    <input type="text" name="name" required placeholder="Title" value="<?=$task_data[0]['name']?>"><br><br>

    <lable>Description *<label><br>
    <textarea name="description" id="description" required><?=$task_data[0]['description']?></textarea><br><br>


    <label>Status *</label><br>

    <select name="status" required placeholder="Status">

        <option value="">Select Status</option>

        <option value="pending" <?php if($task_data[0]['status']=="pending"){echo 'selected="selected"';}?>>Pending</option>
        <option value="in_progress" <?php if($task_data[0]['status']=="in_progress"){echo 'selected="selected"';}?>>In Progress</option>
        <option value="completed" <?php if($task_data[0]['status']=="completed"){echo 'selected="selected"';}?>>Completed</option>

    </select><br><br>

    <button type="button" name="sub" value="sub" id="edit_saveBtn">Submit</button>

    <!-- <button type="button" name="reset" value="reset" id="edit_reset">Reset</button> -->

    <a href="<?=base_url('welcome/view')?>"><button type="button">Back</button></a>

    </form>
</div>

</body>
</html>

<script>
$(document).ready(function(){
    $('#edit_saveBtn').on('click',function(){
        //alert('hi');

        const form = $('#inputForm')[0];
        const formData = new FormData(form);

        $.ajax({
            url : '<?=base_url('welcome/edit_task_data/'.$task_data[0]['id'])?>',
            type : 'post',
            data : formData,
            contentType:false,
            processData:false,
            success : function (response){
                const res = JSON.parse(response);

                if(res.success){
                    alert(res.message);
                    window.location.reload();
                }else{
                    alert(res.message);
                }
            }

        })
    })

    $('#edit_reset').on('click', function(){
        $('#inputform')[0].reset();
    });

})
    </script>